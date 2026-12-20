<?php

namespace app\components;

use Yii;
use yii\base\Component;
use yii\httpclient\Client;

class MidApiService extends Component
{
    public $baseUrl = 'https://api-gw.midvietnam.net';
    public $apiKey = 'e551d9c3f64b9a9faf15456a4160ac06';
    public $secretKeyHash = '333b1b248c847416b03b96bc6c9c5c86';
    public $username = 'nguyentrinh';
    public $password = 'Nguyentrinh2026';

    // Đường dẫn tới file privateNTTV.pem
    public $privateKeyPath = '@app/config/keys/privateNTTV.pem';

    /**
     * Bảng ánh xạ mã lỗi theo tài liệu kỹ thuật V2.0 của MID (Trang 12)
     */
    public static function getErrorMessageByCode($code)
    {
        $errors = [
            1000 => 'Không tìm thấy API key (x-api-key chưa tồn tại trên hệ thống MID)',
            1100 => 'API key không chính xác',
            2000 => 'Request hết hạn (request chỉ tồn tại trong vòng 10 giây)',
            2100 => 'Chữ ký số (x-signature) không chính xác',
            40001 => 'Đường dẫn API không tìm thấy (Route not found)',
            40100 => 'Xác thực không thành công (Authentication failed)',
        ];

        return $errors[$code] ?? "Lỗi không xác định (mã {$code})";
    }

    /**
     * Lấy timestamp hiện tại (mili-giây)
     */
    private function getTimestamp()
    {
        return (string) round(microtime(true) * 1000);
    }

    /**
     * Tạo headers chứa chữ ký số theo tài liệu kỹ thuật MID V2.0 (Mục 3.1)
     */
    private function generateHeaders($method, $payloadData = [])
    {
        $timestamp = $this->getTimestamp();

        // Cấu trúc JSON payload: nếu method GET và không có query thì mặc định là {}
        if ($method === 'GET') {
            $dataStr = empty($payloadData) ? '{}' : json_encode($payloadData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            $dataStr = empty($payloadData) ? '' : json_encode($payloadData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        // 1. Cấu trúc trường INPUT theo tài liệu MID: METHOD|JSON_DATA|timestamp|x-api-key
        // Ví dụ trong tài liệu: GET|JSON.stringify({ imei: "12345" })|timestamp|x-api-key
        $inputString = strtoupper($method) . '|' . $dataStr . '|' . $timestamp . '|' . $this->apiKey;

        // 2. [B1] Nếu có secretKeyHash, dùng HMAC-SHA256 để tạo hash dạng Base64
        // hmac = crypto.createHmac("SHA256", SECRET_KEY_HASH); hmac.digest("base64");
        if (!empty($this->secretKeyHash)) {
            $dataToSign = base64_encode(hash_hmac('sha256', $inputString, $this->secretKeyHash, true));
        } else {
            $dataToSign = $inputString;
        }

        // 3. [B2 & B3] Ký điện tử bằng Private Key RSA SHA256 (file .pem)
        // sign = crypto.createSign("SHA256"); sign.sign(privateKey, "base64");
        $privateKeyPath = Yii::getAlias($this->privateKeyPath);
        if (!file_exists($privateKeyPath)) {
            $altPath1 = Yii::getAlias('@app/config/keys/privateNTTV.pem');
            $altPath2 = Yii::getAlias('@app/configs/keys/privateNTTV.pem');
            if (file_exists($altPath1)) {
                $privateKeyPath = $altPath1;
            } elseif (file_exists($altPath2)) {
                $privateKeyPath = $altPath2;
            } else {
                throw new \Exception("File Private Key không tồn tại tại: " . $privateKeyPath . " (đã tìm thử cả config/keys và configs/keys)");
            }
        }
        $privateKey = file_get_contents($privateKeyPath);

        if (!$privateKey) {
            throw new \Exception("Không thể đọc được file Private Key: " . $privateKeyPath);
        }

        $signature = '';
        $pkeyId = openssl_pkey_get_private($privateKey);
        if (!$pkeyId) {
            throw new \Exception("Private Key không hợp lệ hoặc sai định dạng PEM.");
        }

        openssl_sign($dataToSign, $signature, $pkeyId, OPENSSL_ALGO_SHA256);

        // Mã hóa base64 chữ ký
        $base64Signature = base64_encode($signature);

        return [
            'x-api-key' => $this->apiKey,
            'x-timestamp' => $timestamp,
            'x-signature' => $base64Signature,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * Trích xuất thông điệp lỗi chi tiết từ response API MID
     */
    private function parseApiError($response, $actionName = 'Thao tác')
    {
        $statusCode = $response->getStatusCode();
        $data = $response->data;
        $errorDetails = [];

        if (isset($data['errors']) && is_array($data['errors'])) {
            foreach ($data['errors'] as $err) {
                $code = $err['code'] ?? null;
                if ($code !== null) {
                    $errorDetails[] = "Mã {$code}: " . self::getErrorMessageByCode($code);
                }
            }
        }

        if (isset($data['code']) && !empty($data['code'])) {
            $errorDetails[] = "Mã {$data['code']}: " . self::getErrorMessageByCode($data['code']);
        }

        $msg = $data['message'] ?? $response->getContent();
        $detailStr = !empty($errorDetails) ? ' (' . implode('; ', $errorDetails) . ')' : '';

        return "{$actionName} thất bại (HTTP {$statusCode}): {$msg}{$detailStr}";
    }

    /**
     * Gọi API Login để lấy Token
     */
    public function login()
    {
        $client = new Client(['baseUrl' => $this->baseUrl]);
        $payload = [
            'username' => $this->username,
            'password' => $this->password
        ];

        // Ép sang JSON string chuẩn để body gửi đi và body dùng để ký trùng khớp 100%
        $jsonBody = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $headers = $this->generateHeaders('POST', $payload);

        $response = $client->createRequest()
            ->setMethod('POST')
            ->setUrl('/api/v2/users/login')
            ->addHeaders($headers)
            ->setContent($jsonBody)
            ->send();

        if ($response->isOk) {
            $data = $response->data;
            if (isset($data['data'][0]['token'])) {
                return $data['data'][0]['token'];
            }
            if (isset($data['data']['token'])) {
                return $data['data']['token'];
            }
        }

        $errMsg = $this->parseApiError($response, 'Đăng nhập MID');
        Yii::error("Lỗi đăng nhập MID: " . $errMsg . " | Data: " . json_encode($response->data));
        throw new \Exception($errMsg);
    }

    /**
     * Gọi API lấy dữ liệu GPS Realtime
     */
    public function getRealtimeGps($token)
    {
        $client = new Client(['baseUrl' => $this->baseUrl]);

        // Với phương thức GET, query data rỗng []
        $headers = $this->generateHeaders('GET', []);
        $headers['Authorization'] = 'Bearer ' . $token;

        $response = $client->createRequest()
            ->setMethod('GET')
            ->setUrl('/api/v2/realtime/gps')
            ->addHeaders($headers)
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        $errMsg = $this->parseApiError($response, 'Lấy dữ liệu GPS');
        Yii::error("Lỗi lấy GPS: " . $errMsg . " | Data: " . json_encode($response->data));
        throw new \Exception($errMsg);
    }

    /**
     * Tự động đăng nhập và lấy dữ liệu GPS Realtime
     * @return array
     * @throws \Exception
     */
    public function fetchRealtimeGps()
    {
        $token = $this->login();
        return $this->getRealtimeGps($token);
    }

    /**
     * Gọi API lịch sử hành trình (/api/v2/reports/playback) cho 1 thiết bị IMEI
     * @param string $imei
     * @param int|string $startTimestamp Unix timestamp (giây)
     * @param int|string $endTimestamp Unix timestamp (giây)
     * @param string|null $token
     * @return array
     * @throws \Exception
     */
    public function getPlayback($imei, $startTimestamp, $endTimestamp, $token = null)
    {
        if (empty($token)) {
            $token = $this->login();
        }

        $params = [
            'imei' => trim((string)$imei),
            'start_date' => (string)(int)$startTimestamp,
            'end_date' => (string)(int)$endTimestamp,
        ];

        $headers = $this->generateHeaders('GET', $params);
        $headers['Authorization'] = 'Bearer ' . $token;

        $client = new Client(['baseUrl' => $this->baseUrl]);
        $response = $client->createRequest()
            ->setMethod('GET')
            ->setUrl('/api/v2/reports/playback?' . http_build_query($params))
            ->addHeaders($headers)
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        $errMsg = $this->parseApiError($response, "Lấy playback GPS ({$imei})");
        Yii::error("Lỗi lấy playback MID: " . $errMsg, __METHOD__);
        throw new \Exception($errMsg);
    }

    /**
     * Tổng hợp thời gian bật máy (acc=1), thời gian di chuyển (speed>0) và quãng đường (km) từ mảng route playback.
     *
     * @param array $route
     * @return array ['acc_seconds' => int, 'moving_seconds' => int, 'distance_km' => float, 'points_count' => int]
     */
    public static function summarizePlaybackRoute(array $route)
    {
        $pointsCount = count($route);
        if ($pointsCount === 0) {
            return [
                'acc_seconds' => 0,
                'moving_seconds' => 0,
                'distance_km' => 0.0,
                'points_count' => 0,
            ];
        }

        usort($route, function ($a, $b) {
            return ((int)($a['time'] ?? 0)) <=> ((int)($b['time'] ?? 0));
        });

        $accSeconds = 0;
        $movingSeconds = 0;
        $distMeters = 0.0;
        $hasTotalDistance = false;
        $prev = null;

        foreach ($route as $curr) {
            if (!is_array($curr) || empty($curr['time'])) {
                continue;
            }
            if ($prev !== null) {
                $dt = (int)$curr['time'] - (int)$prev['time'];
                $deltaMeters = 0.0;
                if (isset($curr['total_distance'], $prev['total_distance'])) {
                    $hasTotalDistance = true;
                    $delta = (float)$curr['total_distance'] - (float)$prev['total_distance'];
                    if ($delta > 0 && $delta < 500000) {
                        $deltaMeters = $delta;
                        $distMeters += $delta;
                    }
                }

                // API playback của MID nén điểm khá thưa (có thể cách nhau >5 phút tới vài giờ trong sân tập).
                // Chỉ tính khi điểm trước đang bật máy (acc=1), cho đến khi gặp điểm tiếp theo (kể cả điểm báo tắt acc=0),
                // giới hạn 21600s (6 giờ) để tránh cộng dồn nếu mất bản tin tắt máy qua đêm.
                if ($dt > 0 && $dt <= 21600 && (int)($prev['acc'] ?? 0) === 1) {
                    $accSeconds += $dt;
                    if ((float)($prev['speed'] ?? 0) > 0 || (float)($curr['speed'] ?? 0) > 0 || $deltaMeters >= 50) {
                        $movingSeconds += $dt;
                    }
                }
            }
            $prev = $curr;
        }

        $distanceKm = 0.0;
        if ($hasTotalDistance) {
            $distanceKm = round($distMeters / 1000, 2);
        } elseif (isset($route[$pointsCount - 1]['distance'])) {
            $distanceKm = round(((float)$route[$pointsCount - 1]['distance']) / 10, 2);
        }

        return [
            'acc_seconds' => $accSeconds,
            'moving_seconds' => $movingSeconds,
            'distance_km' => $distanceKm,
            'points_count' => $pointsCount,
        ];
    }

    /**
     * Gọi song song API /api/v2/reports/playback cho danh sách nhiều IMEI bằng curl_multi.
     *
     * @param array $imeiList
     * @param int $startTimestamp
     * @param int $endTimestamp
     * @param int $concurrency
     * @return array [imei => ['ok' => bool, 'acc_seconds' => int, 'moving_seconds' => int, 'distance_km' => float, 'points_count' => int, 'error' => string|null]]
     */
    public function fetchPlaybackBatch(array $imeiList, $startTimestamp, $endTimestamp, $concurrency = 8)
    {
        $uniqueImeis = array_values(array_unique(array_filter(array_map('trim', $imeiList))));
        if (empty($uniqueImeis)) {
            return [];
        }

        $token = $this->login();
        $results = [];
        $baseUrl = rtrim($this->baseUrl, '/');
        $startStr = (string)(int)$startTimestamp;
        $endStr = (string)(int)$endTimestamp;
        $chunks = array_chunk($uniqueImeis, max(1, (int)$concurrency));

        foreach ($chunks as $chunk) {
            if (function_exists('curl_multi_init')) {
                $mh = curl_multi_init();
                $handles = [];
                foreach ($chunk as $imei) {
                    $params = [
                        'imei' => $imei,
                        'start_date' => $startStr,
                        'end_date' => $endStr,
                    ];
                    $headers = $this->generateHeaders('GET', $params);
                    $headers['Authorization'] = 'Bearer ' . $token;
                    $curlHeaders = [];
                    foreach ($headers as $k => $v) {
                        $curlHeaders[] = $k . ': ' . $v;
                    }

                    $ch = curl_init();
                    curl_setopt_array($ch, [
                        CURLOPT_URL => $baseUrl . '/api/v2/reports/playback?' . http_build_query($params),
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_CONNECTTIMEOUT => 8,
                        CURLOPT_TIMEOUT => 20,
                        CURLOPT_HTTPHEADER => $curlHeaders,
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_SSL_VERIFYHOST => false,
                    ]);
                    curl_multi_add_handle($mh, $ch);
                    $handles[$imei] = $ch;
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

                foreach ($handles as $imei => $ch) {
                    $errNo = curl_errno($ch);
                    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    $body = curl_multi_getcontent($ch);
                    curl_multi_remove_handle($mh, $ch);
                    curl_close($ch);

                    if ($errNo !== 0 || $httpCode < 200 || $httpCode >= 400 || !is_string($body)) {
                        $results[$imei] = [
                            'ok' => false,
                            'acc_seconds' => 0,
                            'moving_seconds' => 0,
                            'distance_km' => 0.0,
                            'points_count' => 0,
                            'error' => "HTTP {$httpCode} (curl {$errNo})",
                        ];
                        continue;
                    }

                    $decoded = json_decode($body, true);
                    if (!is_array($decoded) || (isset($decoded['status']) && (int)$decoded['status'] !== 200 && (int)$decoded['status'] !== 1 && $decoded['result'] !== true)) {
                        $results[$imei] = [
                            'ok' => false,
                            'acc_seconds' => 0,
                            'moving_seconds' => 0,
                            'distance_km' => 0.0,
                            'points_count' => 0,
                            'error' => $decoded['message'] ?? 'Dữ liệu API không hợp lệ',
                        ];
                        continue;
                    }

                    $route = $decoded['data']['route'] ?? [];
                    if (!is_array($route)) {
                        $route = [];
                    }
                    $summary = self::summarizePlaybackRoute($route);
                    $summary['ok'] = true;
                    $summary['error'] = null;
                    $results[$imei] = $summary;
                }
                curl_multi_close($mh);
            } else {
                foreach ($chunk as $imei) {
                    try {
                        $decoded = $this->getPlayback($imei, $startTimestamp, $endTimestamp, $token);
                        $route = $decoded['data']['route'] ?? [];
                        $summary = self::summarizePlaybackRoute(is_array($route) ? $route : []);
                        $summary['ok'] = true;
                        $summary['error'] = null;
                        $results[$imei] = $summary;
                    } catch (\Throwable $e) {
                        $results[$imei] = [
                            'ok' => false,
                            'acc_seconds' => 0,
                            'moving_seconds' => 0,
                            'distance_km' => 0.0,
                            'points_count' => 0,
                            'error' => $e->getMessage(),
                        ];
                    }
                }
            }
        }

        return $results;
    }
}
