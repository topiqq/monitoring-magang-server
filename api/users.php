<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

require '../middleware/auth.php';

include_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

// ========= GET =========
if ($method === 'GET') {

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $q = $conn->query("SELECT * FROM users WHERE user_id=$id");
        echo json_encode($q->fetch_assoc());
        exit;
    }

    $q = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
    $data = [];
    while ($row = $q->fetch_assoc()) $data[] = $row;

    echo json_encode($data);
    exit;
}

// ========= POST =========
if ($method === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    $email = $input['email'];
    $password = md5($input['password']);
    $role = $input['role'];
    $id_ref = $input['id_ref'] ?? "NULL";

    $sql = "INSERT INTO users (email, password, role, id_ref)
            VALUES ('$email', '$password', '$role', $id_ref)";

    if ($conn->query($sql)) {
        echo json_encode(["status"=>"success", "message"=>"User ditambahkan"]);
    } else {
        echo json_encode(["status"=>"error", "message"=>$conn->error]);
    }
    exit;
}

// ========= PUT =========
if ($method === 'PUT') {
    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input['user_id'];
    $email = $input['email'];
    $password = md5($input['password']);
    $role = $input['role'];
    $id_ref = $input['id_ref'];

    $sql = "UPDATE users SET
            email='$email',
            password='$password',
            role='$role',
            id_ref='$id_ref'
            WHERE user_id=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status"=>"success", "message"=>"User diperbarui"]);
    } else {
        echo json_encode(["status"=>"error", "message"=>$conn->error]);
    }
    exit;
}

// ========= DELETE =========
if ($method === 'DELETE') {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM users WHERE user_id=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status"=>"success", "message"=>"User dihapus"]);
    } else {
        echo json_encode(["status"=>"error", "message"=>$conn->error]);
    }
    exit;
}

echo json_encode(["status"=>"error", "message"=>"Method tidak valid"]);
?>
