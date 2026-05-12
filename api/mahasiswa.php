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

// tambah mahasiswa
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

// edit mahasiswa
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

// hapus mahasiswa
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

// mahasiswa berdasarkan dosen
if (isset($_GET['id_dosen'])) {
    $id = intval($_GET['id_dosen']);

    $q = $conn->query("
        SELECT m.*, p.nama_perusahaan
        FROM mahasiswa m
        LEFT JOIN perusahaan p ON m.id_perusahaan = p.id_perusahaan
        WHERE id_dosen = $id
        ORDER BY nama ASC
    ");

    $data = [];
    while ($row = $q->fetch_assoc())
        $data[] = $row;

    echo json_encode($data);
    exit;
}
if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $q = $conn->query("SELECT * FROM mahasiswa WHERE id_mahasiswa=$id");

        if ($q->num_rows > 0) {
            echo json_encode($q->fetch_assoc());
        } else {
            echo json_encode(["status" => "error", "message" => "Mahasiswa tidak ditemukan"]);
        }
        exit;
    }
    $sql = "SELECT m.*, 
        d.nama_dosen AS nama_dosen,
        p.nama_perusahaan
        FROM mahasiswa m
        LEFT JOIN dosen d ON m.id_dosen = d.id_dosen
        LEFT JOIN perusahaan p ON m.id_perusahaan = p.id_perusahaan";

    $q = $conn->query($sql);

    $data = [];
    while ($row = $q->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    $nama = $input['nama'] ?? '';
    $nim = $input['nim'] ?? '';
    $no_hp = $input['no_hp'] ?? '';
    $email = $input['email'] ?? '';
    $alamat = $input['alamat'] ?? '';
    $id_dosen = $input['id_dosen'] ?? '';
    $id_perusahaan = $input['id_perusahaan'] ?? '';

    if ($nama == '' || $nim == '') {
        echo json_encode(["status" => "error", "message" => "Nama dan NIM wajib diisi"]);
        exit;
    }

    $sql = "INSERT INTO mahasiswa (nama, nim, no_hp, email, alamat, id_dosen, id_perusahaan)
            VALUES ('$nama', '$nim', '$no_hp', '$email', '$alamat', '$id_dosen', '$id_perusahaan')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Mahasiswa berhasil ditambahkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

if ($method === 'PUT') {
    $put = json_decode(file_get_contents("php://input"), true);

    $id = intval($put['id_mahasiswa']);
    $nama = $put['nama'];
    $nim = $put['nim'];
    $no_hp = $put['no_hp'];
    $email = $put['email'];
    $alamat = $put['alamat'];
    $id_dosen = $put['id_dosen'];
    $id_perusahaan = $put['id_perusahaan'];

    $sql = "UPDATE mahasiswa 
            SET nama='$nama', nim='$nim', no_hp='$no_hp', email='$email', alamat='$alamat', id_dosen='$id_dosen', id_perusahaan='$id_perusahaan'
            WHERE id_mahasiswa=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Mahasiswa berhasil diperbarui"]);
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
    $sql = "DELETE FROM mahasiswa WHERE id_mahasiswa=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Mahasiswa dihapus"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

echo json_encode(["status" => "error", "message" => "Method tidak dikenali"]);
exit;
?>