<?php

require_once __DIR__ . '/response.php';

function rateLimit(int $maxRequests = 2, int $seconds = 30): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $storagePath = __DIR__ . '/../storage';

    if (!is_dir($storagePath)) {
        mkdir($storagePath, 0777, true);
    }

    $file = $storagePath . '/' . md5($ip) . '.json';

    $currentTime = time();

    $data = [
        'count' => 0,
        'start_time' => $currentTime
    ];

    if (file_exists($file)) {
        $content = json_decode(file_get_contents($file), true);

        if ($content) {
            $data = $content;
        }
    }

    if (($currentTime - $data['start_time']) > $seconds) {
        $data = [
            'count' => 0,
            'start_time' => $currentTime
        ];
    }

    $data['count']++;

    file_put_contents($file, json_encode($data));

    if ($data['count'] > $maxRequests) {
        $code_status = http_response_code(429);

        echo jsonResponse([
            'status' => false,
            'message' => 'تعداد درخواست های شما در 60 ثانیه ی اخیر بیش از حد مجاز بوده است.',
        ], $code_status);

        exit;
    }
}
