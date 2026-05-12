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

// ================= RBAC =====================

// tambah dosen
if ($method === 'POST') {

    if ($decoded->role != 'admin') {

        http_response_code(403);

        echo json_encode([
            "message" =>
                "Akses khusus admin"
        ]);

        exit;
    }
}

// edit dosen
if ($method === 'PUT') {

    if ($decoded->role != 'admin') {

        http_response_code(403);

        echo json_encode([
            "message" =>
                "Akses khusus admin"
        ]);

        exit;
    }
}

// hapus dosen
if ($method === 'DELETE') {

    if ($decoded->role != 'admin') {

        http_response_code(403);

        echo json_encode([
            "message" =>
                "Akses khusus admin"
        ]);

        exit;
    }
}

if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $q = $conn->query("SELECT * FROM dosen WHERE id_dosen=$id");

        if ($q->num_rows > 0) {
            echo json_encode($q->fetch_assoc());
        } else {
            echo json_encode(["status" => "error", "message" => "Dosen tidak ditemukan"]);
        }
        exit;
    }
    $q = $conn->query("SELECT * FROM dosen ORDER BY nama_dosen ASC");
    $data = [];
    while ($row = $q->fetch_assoc())
        $data[] = $row;

    echo json_encode($data);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    $nama = $input['nama_dosen'] ?? '';
    $nip = $input['nip'] ?? '';
    $no_hp = $input['no_hp'] ?? '';
    $email = $input['email'] ?? '';
    $alamat = $input['alamat'] ?? '';

    if ($nama == '' || $email == '') {
        echo json_encode(["status" => "error", "message" => "Nama dosen dan email wajib diisi"]);
        exit;
    }

    $sql = "INSERT INTO dosen (nama_dosen, nip, no_hp, email, alamat)
            VALUES ('$nama', '$nip', '$no_hp', '$email', '$alamat')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Dosen berhasil ditambahkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

if ($method === 'PUT') {
    $put = json_decode(file_get_contents("php://input"), true);

    $id = intval($put['id_dosen']);
    $nama = $put['nama_dosen'];
    $nip = $put['nip'];
    $no_hp = $put['no_hp'];
    $email = $put['email'];
    $alamat = $put['alamat'];

    $sql = "UPDATE dosen 
            SET nama_dosen='$nama', nip='$nip', no_hp='$no_hp', email='$email', alamat='$alamat'
            WHERE id_dosen=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Data dosen diperbarui"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

if ($method === 'DELETE') {
    if (!isset($_GET['id'])) {
        echo json_encode(["status" => "error", "message" => "Parameter id wajib"]);
        exit;
    }

    $id = intval($_GET['id']);

    $sql = "DELETE FROM dosen WHERE id_dosen=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Dosen berhasil dihapus"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

echo json_encode(["status" => "error", "message" => "Method tidak dikenali"]);
exit;
?>