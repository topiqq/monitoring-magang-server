<?php

require '../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$key = "ini_adalah_kunci_rahasia_minimal_32_karakter_ya_123456";

$headers = getallheaders();

if (!isset($headers['Authorization'])) {

    http_response_code(401);

    echo json_encode([
        "message" => "Token tidak ditemukan"
    ]);

    exit();
}

$token = str_replace(
    "Bearer ",
    "",
    $headers['Authorization']
);

try {

    $decoded = JWT::decode(
        $token,
        new Key($key, 'HS256')
    );

} catch (Exception $e) {

    http_response_code(401);

    echo json_encode([
        "message" => "Token tidak valid"
    ]);

    exit();
}
?>