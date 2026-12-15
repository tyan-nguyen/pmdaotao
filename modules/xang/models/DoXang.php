<?php

namespace app\modules\xang\models;

use Yii;
use app\modules\xang\models\base\DoXangBase;
use yii\helpers\FileHelper;

/**
 * DoXang model
 */
class DoXang extends DoXangBase
{
    /**
     * Sự kiện afterSave: chỉ gọi API chụp ảnh camera khi tạo mới record
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            $this->chupAnhCamera();
        }
    }

    /**
     * Gọi đồng thời các API chụp ảnh đã cấu hình trên cây xăng (Camera 1 & Camera 2) bằng curl_multi
     * và lưu vào thư mục uploads/xang.
     *
     * @param bool $onlyMissing Chỉ chụp các camera chưa có file ảnh hợp lệ trên đĩa
     * @return bool Trả về true nếu chụp và lưu được ít nhất 1 ảnh
     */
    public function chupAnhCamera($onlyMissing = false)
    {
        $cayXang = $this->cayXang ?: ($this->id_cay_xang ? CayXang::findOne($this->id_cay_xang) : null);
        if (!$cayXang) {
            return false;
        }

        $uploadDir = Yii::getAlias('@webroot/uploads/xang/');
        if (!is_dir($uploadDir)) {
            FileHelper::createDirectory($uploadDir, 0775, true);
        }

        $slots = [
            1 => [
                'api' => trim((string)$cayXang->link_api_capture),
                'col' => 'link_capture',
            ],
            2 => [
                'api' => trim((string)$cayXang->link_api_capture_2),
                'col' => 'link_capture_2',
            ],
        ];

        $urlsToFetch = [];
        foreach ($slots as $slotNo => $slotCfg) {
            if ($slotCfg['api'] === '') {
                continue;
            }
            $col = $slotCfg['col'];
            if ($onlyMissing && !empty($this->$col) && is_file($uploadDir . $this->$col)) {
                continue;
            }
            $urlsToFetch[$slotNo] = $slotCfg['api'];
        }

        if (empty($urlsToFetch)) {
            return false;
        }

        $responses = self::fetchUrlsConcurrently($urlsToFetch, 5);
        $updates = [];
        $stamp = date('Ymd_His');

        foreach ($urlsToFetch as $slotNo => $apiUrl) {
            $imgData = $responses[$slotNo] ?? false;
            if (!is_string($imgData) || $imgData === '') {
                continue;
            }
            if (function_exists('getimagesizefromstring') && @getimagesizefromstring($imgData) === false) {
                Yii::warning("API camera {$slotNo} trả về dữ liệu không phải ảnh hợp lệ cho lượt đổ ID {$this->id}.", __METHOD__);
                continue;
            }

            $fileName = 'snap_xang_' . $stamp . '_' . $this->id . '_' . $slotNo . '.jpg';
            $savePath = $uploadDir . $fileName;
            if (@file_put_contents($savePath, $imgData) !== false) {
                $col = $slots[$slotNo]['col'];
                $this->$col = $fileName;
                $updates[$col] = $fileName;
            }
        }

        if (!empty($updates)) {
            $this->updateAttributes($updates);
            return true;
        }

        return false;
    }

    /**
     * Tải song song nhiều URL qua curl_multi (fallback sang file_get_contents nếu thiếu curl_multi).
     *
     * @param array $urls [key => url]
     * @param int $timeoutSeconds
     * @return array [key => string|false]
     */
    protected static function fetchUrlsConcurrently(array $urls, $timeoutSeconds = 5)
    {
        $results = array_fill_keys(array_keys($urls), false);
        if (empty($urls)) {
            return $results;
        }

        if (function_exists('curl_multi_init')) {
            $mh = curl_multi_init();
            $handles = [];
            foreach ($urls as $key => $url) {
                $ch = curl_init();
                curl_setopt_array($ch, [
                    CURLOPT_URL => $url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_CONNECTTIMEOUT => $timeoutSeconds,
                    CURLOPT_TIMEOUT => $timeoutSeconds,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_VERIFYHOST => false,
                ]);
                curl_multi_add_handle($mh, $ch);
                $handles[$key] = $ch;
            }

            $running = null;
            do {
                $status = curl_multi_exec($mh, $running);
                if ($running > 0) {
                    if (curl_multi_select($mh, 0.2) === -1) {
                        usleep(10000);
                    }
                }
            } while ($running > 0 && $status === CURLM_OK);

            foreach ($handles as $key => $ch) {
                $errNo = curl_errno($ch);
                $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $body = curl_multi_getcontent($ch);
                if ($errNo === 0 && $httpCode >= 200 && $httpCode < 400 && is_string($body) && strlen($body) > 0) {
                    $results[$key] = $body;
                } else {
                    Yii::error("Lỗi gọi API camera {$key} ({$urls[$key]}): curl_errno={$errNo}, http_code={$httpCode}", __METHOD__);
                }
                curl_multi_remove_handle($mh, $ch);
                curl_close($ch);
            }
            curl_multi_close($mh);
            return $results;
        }

        $context = stream_context_create([
            'http' => ['timeout' => $timeoutSeconds, 'ignore_errors' => true],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        foreach ($urls as $key => $url) {
            try {
                $data = @file_get_contents($url, false, $context);
                if ($data !== false && strlen($data) > 0) {
                    $results[$key] = $data;
                }
            } catch (\Throwable $e) {
                Yii::error("Lỗi chụp ảnh camera {$key} cho lượt đổ: " . $e->getMessage(), __METHOD__);
            }
        }
        return $results;
    }

    /**
     * Kiểm tra nếu thiếu ảnh 1 hoặc ảnh 2 (so với cấu hình API của cây xăng) thì chụp bù camera còn thiếu.
     * Dùng cho thao tác xác nhận.
     *
     * @return bool
     */
    public function kiemTraVaChupLaiAnh()
    {
        $cayXang = $this->cayXang ?: ($this->id_cay_xang ? CayXang::findOne($this->id_cay_xang) : null);
        $uploadDir = Yii::getAlias('@webroot/uploads/xang/');

        $missing1 = $cayXang && trim((string)$cayXang->link_api_capture) !== ''
            && (empty($this->link_capture) || !is_file($uploadDir . $this->link_capture));
        $missing2 = $cayXang && trim((string)$cayXang->link_api_capture_2) !== ''
            && (empty($this->link_capture_2) || !is_file($uploadDir . $this->link_capture_2));

        if (!$missing1 && !$missing2) {
            return true;
        }

        return $this->chupAnhCamera(true);
    }

    /**
     * Lấy đường dẫn URL của hình ảnh camera 1
     * @return string|null
     */
    public function getImageUrl()
    {
        if (!empty($this->link_capture)) {
            $filePath = Yii::getAlias('@webroot/uploads/xang/' . $this->link_capture);
            if (is_file($filePath)) {
                return Yii::getAlias('@web/uploads/xang/' . $this->link_capture);
            }
        }
        return null;
    }

    /**
     * Lấy đường dẫn URL của hình ảnh camera 2
     * @return string|null
     */
    public function getImageUrl2()
    {
        if (!empty($this->link_capture_2)) {
            $filePath = Yii::getAlias('@webroot/uploads/xang/' . $this->link_capture_2);
            if (is_file($filePath)) {
                return Yii::getAlias('@web/uploads/xang/' . $this->link_capture_2);
            }
        }
        return null;
    }

    /**
     * Lấy danh sách tất cả hình ảnh camera hợp lệ của lượt đổ xăng.
     *
     * @return array [['slot' => int, 'label' => string, 'url' => string, 'file' => string], ...]
     */
    public function getImageUrls()
    {
        $items = [];
        if (($u1 = $this->getImageUrl()) !== null) {
            $items[] = [
                'slot' => 1,
                'label' => 'Camera 1',
                'url' => $u1,
                'file' => $this->link_capture,
            ];
        }
        if (($u2 = $this->getImageUrl2()) !== null) {
            $items[] = [
                'slot' => 2,
                'label' => 'Camera 2',
                'url' => $u2,
                'file' => $this->link_capture_2,
            ];
        }
        return $items;
    }
}
