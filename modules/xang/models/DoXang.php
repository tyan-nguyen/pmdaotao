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
     * Gọi API chụp ảnh từ cây xăng và lưu vào thư mục uploads/xang
     * @return bool
     */
    public function chupAnhCamera()
    {
        if (!$this->cayXang || empty($this->cayXang->link_api_capture)) {
            return false;
        }

        $apiUrl = trim($this->cayXang->link_api_capture);

        try {
            // Thiết lập context timeout 5 giây để tránh bị treo hệ thống nếu camera offline
            $context = stream_context_create([
                'http' => [
                    'timeout' => 5,
                    'ignore_errors' => true,
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ]
            ]);

            $imgData = @file_get_contents($apiUrl, false, $context);

            if ($imgData !== false && strlen($imgData) > 0) {
                $uploadDir = Yii::getAlias('@webroot/uploads/xang/');
                if (!is_dir($uploadDir)) {
                    FileHelper::createDirectory($uploadDir, 0775, true);
                }

                $fileName = 'snap_xang_' . date('Ymd_His') . '_' . $this->id . '.jpg';
                $savePath = $uploadDir . $fileName;

                if (@file_put_contents($savePath, $imgData) !== false) {
                    $this->updateAttributes(['link_capture' => $fileName]);
                    return true;
                }
            }
        } catch (\Exception $e) {
            Yii::error("Lỗi chụp ảnh camera cây xăng cho lượt đổ ID {$this->id}: " . $e->getMessage(), __METHOD__);
        }

        return false;
    }

    /**
     * Kiểm tra nếu chưa có ảnh hoặc file ảnh không tồn tại thì mới chụp lại
     * Dùng cho thao tác xác nhận
     * @return bool
     */
    public function kiemTraVaChupLaiAnh()
    {
        $needCapture = false;

        if (empty($this->link_capture)) {
            $needCapture = true;
        } else {
            $filePath = Yii::getAlias('@webroot/uploads/xang/' . $this->link_capture);
            if (!file_exists($filePath)) {
                $needCapture = true;
            }
        }

        if ($needCapture) {
            return $this->chupAnhCamera();
        }

        return true;
    }

    /**
     * Lấy đường dẫn URL của hình ảnh
     * @return string|null
     */
    public function getImageUrl()
    {
        if (!empty($this->link_capture)) {
            $filePath = Yii::getAlias('@webroot/uploads/xang/' . $this->link_capture);
            if (file_exists($filePath)) {
                return Yii::getAlias('@web/uploads/xang/' . $this->link_capture);
            }
        }
        return null;
    }
}
