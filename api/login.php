<?php

header("Content-Type: application/json");

require '../vendor/autoload.php';
require "../config/db.php";

use Firebase\JWT\JWT;

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email == '' || $password == '') {

    echo json_encode([
        "status" => "error",
        "message" => "Email dan password wajib diisi"
    ]);

    exit();
}

$stmt = $conn->prepare(
    "SELECT * FROM users WHERE email=?"
);

$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    echo json_encode([
        "status" => "error",
        "message" => "Login gagal"
    ]);

    exit();
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {

    echo json_encode([
        "status" => "error",
        "message" => "Password salah"
    ]);

    exit();
}

$key = "ini_adalah_kunci_rahasia_minimal_32_karakter_ya_123456";

$payload = [
    "id" => $user['user_id'],
    "email" => $user['email'],
    "role" => $user['role'],
    "exp" => time() + 3600
];

$jwt = JWT::encode($payload, $key, 'HS256');

$response = [
    "status" => "success",
    "token" => $jwt,
    "role" => $user['role'],
    "email" => $user['email'],
    "user" => $user
];

echo json_encode($response);
?>