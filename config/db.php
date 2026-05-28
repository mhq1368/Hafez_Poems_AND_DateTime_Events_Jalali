<?php

// $host = "localhost";
// $dbname = "kalair29_api";
// $username = "kalair29_api";
// $password = "],)cZ2s-?4dA22zj";

$host = 'localhost';
$dbname = 'dbapi';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'message' => 'خطا در اتصال به دیتابیس'
    ], JSON_UNESCAPED_UNICODE);
}
