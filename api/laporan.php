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

// CREATE laporan
if ($method === 'POST') {

    if ($decoded->role != 'mahasiswa') {

        http_response_code(403);

        echo json_encode([
            "status" => "error",
            "message" =>
                "Hanya mahasiswa yang dapat membuat laporan"
        ]);

        exit;
    }
}

// UPDATE laporan
if ($method === 'PUT') {

    if ($decoded->role != 'mahasiswa') {

        http_response_code(403);

        echo json_encode([
            "status" => "error",
            "message" =>
                "Hanya mahasiswa yang dapat mengedit laporan"
        ]);

        exit;
    }
}

// DELETE laporan
if ($method === 'DELETE') {

    if (
        $decoded->role != 'mahasiswa' &&
        $decoded->role != 'admin'
    ) {

        http_response_code(403);

        echo json_encode([
            "status" => "error",
            "message" =>
                "Akses ditolak"
        ]);

        exit;
    }
}

// ========== GET ==========
if ($method === 'GET') {

    // GET detail laporan
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $q = $conn->query("
            SELECT l.*, m.nama AS nama_mahasiswa, 
            e.id_evaluasi, e.nilai, e.catatan, e.tanggal_evaluasi
            FROM laporan l
            LEFT JOIN mahasiswa m ON l.id_mahasiswa = m.id_mahasiswa
            LEFT JOIN evaluasi e ON e.id_laporan = l.id_laporan
            WHERE l.id_laporan = $id
            ");

        echo json_encode($q->fetch_assoc());
        exit;
    }
    // berdasarkan dosen
    if (isset($_GET['id_dosen']) && !isset($_GET['belum_evaluasi'])) {
        $id = intval($_GET['id_dosen']);

        $q = $conn->query("
        SELECT l.*, m.nama AS nama_mahasiswa,
               e.id_evaluasi, e.nilai, e.catatan
        FROM laporan l
        LEFT JOIN mahasiswa m ON l.id_mahasiswa = m.id_mahasiswa
        LEFT JOIN evaluasi e ON e.id_laporan = l.id_laporan
        WHERE m.id_dosen = $id
        ORDER BY l.tanggal DESC
    ");

        $data = [];
        while ($row = $q->fetch_assoc())
            $data[] = $row;

        echo json_encode($data);
        exit;
    }

    // GET laporan berdasarkan mahasiswa
    if (isset($_GET['id_mahasiswa'])) {
        $id = intval($_GET['id_mahasiswa']);

        $q = $conn->query("
        SELECT 
            l.*, 
            m.nama AS nama_mahasiswa,
            e.id_evaluasi, 
            e.nilai, 
            e.catatan
        FROM laporan l
        LEFT JOIN mahasiswa m ON l.id_mahasiswa = m.id_mahasiswa
        LEFT JOIN evaluasi e ON e.id_laporan = l.id_laporan
        WHERE l.id_mahasiswa = $id
        ORDER BY l.tanggal DESC
    ");


        $data = [];
        while ($row = $q->fetch_assoc())
            $data[] = $row;

        echo json_encode($data);
        exit;
    }
    // GET laporan belum dievaluasi oleh dosen (untuk dashboard dosen)
    if (isset($_GET['belum_evaluasi'])) {

        $id_dosen = isset($_GET['id_dosen']) ? intval($_GET['id_dosen']) : 0;
        $id_mhs = isset($_GET['id_mahasiswa']) ? intval($_GET['id_mahasiswa']) : 0;

        $sql = "
        SELECT l.*, m.nama AS nama_mahasiswa
        FROM laporan l
        LEFT JOIN mahasiswa m ON l.id_mahasiswa = m.id_mahasiswa
        LEFT JOIN evaluasi e ON e.id_laporan = l.id_laporan
        WHERE e.id_evaluasi IS NULL
        AND m.id_dosen = $id_dosen
    ";

        if ($id_mhs > 0) {
            $sql .= " AND l.id_mahasiswa = $id_mhs ";
        }

        $sql .= " ORDER BY l.tanggal DESC ";

        $q = $conn->query($sql);

        $data = [];
        while ($row = $q->fetch_assoc())
            $data[] = $row;

        echo json_encode($data);
        exit;
    }
    // GET semua laporan
    $q = $conn->query("
        SELECT l.*, m.nama AS nama_mahasiswa
        FROM laporan l
        LEFT JOIN mahasiswa m ON l.id_mahasiswa = m.id_mahasiswa
        ORDER BY l.tanggal DESC
    ");

    $data = [];
    while ($row = $q->fetch_assoc())
        $data[] = $row;

    echo json_encode($data);
    exit;
}

// ========== POST (TAMBAH) ==========
if ($method === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    $id_mahasiswa = $input['id_mahasiswa'];
    $tanggal = $input['tanggal'];
    $aktivitas = $input['aktivitas'];

    $sql = "INSERT INTO laporan (id_mahasiswa, tanggal, aktivitas)
            VALUES ('$id_mahasiswa', '$tanggal', '$aktivitas')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Laporan ditambahkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

// ========== PUT (UPDATE) ==========
if ($method === 'PUT') {
    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input['id_laporan'];
    $tanggal = $input['tanggal'];
    $aktivitas = $input['aktivitas'];

    $sql = "UPDATE laporan SET 
            tanggal = '$tanggal',
            aktivitas = '$aktivitas'
            WHERE id_laporan = $id";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Laporan diperbarui"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

// ========== DELETE ==========
if ($method === 'DELETE') {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM laporan WHERE id_laporan=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Laporan dihapus"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

echo json_encode(["status" => "error", "message" => "Method tidak valid"]);
exit;
?>