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

// tambah perusahaan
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

// edit perusahaan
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

// hapus perusahaan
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

// ================== GET ==================
if ($method === 'GET') {

    // Ambil detail perusahaan by ID
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $q = $conn->query("SELECT * FROM perusahaan WHERE id_perusahaan=$id");

        if ($q->num_rows > 0) {
            echo json_encode($q->fetch_assoc());
        } else {
            echo json_encode(["status" => "error", "message" => "Perusahaan tidak ditemukan"]);
        }
        exit;
    }

    // Ambil semua perusahaan
    $q = $conn->query("SELECT * FROM perusahaan");
    $data = [];
    while ($row = $q->fetch_assoc())
        $data[] = $row;

    echo json_encode($data);
    exit;
}


// ================== POST ==================
if ($method === 'POST') {

    $input = json_decode(file_get_contents("php://input"), true);

    $nama = $input['nama_perusahaan'] ?? '';
    $alamat = $input['alamat'] ?? '';
    $email = $input['email'] ?? '';
    $posisi = $input['posisi_magang'] ?? '';

    if ($nama == '') {
        echo json_encode(["status" => "error", "message" => "Nama perusahaan wajib diisi"]);
        exit;
    }

    $sql = "INSERT INTO perusahaan (nama_perusahaan, alamat, email, posisi_magang)
            VALUES ('$nama', '$alamat', '$email', '$posisi')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Perusahaan berhasil ditambahkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}


// ================== PUT ==================
if ($method === 'PUT') {
    $put = json_decode(file_get_contents("php://input"), true);

    $id = intval($put['id_perusahaan']);
    $nama = $put['nama_perusahaan'];
    $alamat = $put['alamat'];
    $email = $put['email'];
    $posisi = $put['posisi_magang'];

    $sql = "UPDATE perusahaan
            SET nama_perusahaan='$nama', alamat='$alamat',
                email='$email', posisi_magang='$posisi'
            WHERE id_perusahaan=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Perusahaan berhasil diperbarui"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}


// ================== DELETE ==================
if ($method === 'DELETE') {

    if (!isset($_GET['id'])) {
        echo json_encode(["status" => "error", "message" => "Parameter id wajib"]);
        exit;
    }

    $id = intval($_GET['id']);

    $sql = "DELETE FROM perusahaan WHERE id_perusahaan=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Perusahaan dihapus"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}


// ================== METHOD TIDAK VALID ==================
echo json_encode(["status" => "error", "message" => "Method tidak dikenali"]);
exit;

?>