<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
require '../middleware/auth.php';
include_once "../config/db.php";

$method = $_SERVER['REQUEST_METHOD'];

// ================= RBAC =====================

// CREATE evaluasi
if ($method === 'POST') {

    if ($decoded->role != 'dosen') {

        http_response_code(403);

        echo json_encode([
            "status" => "error",
            "message" =>
                "Hanya dosen yang dapat membuat evaluasi"
        ]);

        exit;
    }
}

// UPDATE evaluasi
if ($method === 'PUT') {

    if ($decoded->role != 'dosen') {

        http_response_code(403);

        echo json_encode([
            "status" => "error",
            "message" =>
                "Hanya dosen yang dapat mengedit evaluasi"
        ]);

        exit;
    }
}

// DELETE evaluasi
if ($method === 'DELETE') {

    if (
        $decoded->role != 'dosen' &&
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

// ================= GET =====================
if ($method === 'GET') {

    // detail evaluasi
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);

        $q = $conn->query("
            SELECT 
                e.*,
                m.nama AS nama_mahasiswa,
                d.nama_dosen,
                l.aktivitas,
                l.tanggal AS tanggal_laporan
            FROM evaluasi e
            LEFT JOIN mahasiswa m ON e.id_mahasiswa = m.id_mahasiswa
            LEFT JOIN dosen d ON e.id_dosen = d.id_dosen
            LEFT JOIN laporan l ON e.id_laporan = l.id_laporan
            WHERE e.id_evaluasi = $id
        ");

        echo json_encode($q->fetch_assoc());
        exit;
    }

    // evaluasi berdasarkan mahasiswa
    if (isset($_GET['id_mahasiswa'])) {
        $id = intval($_GET['id_mahasiswa']);

        $q = $conn->query("
            SELECT 
                e.*,
                d.nama_dosen,
                l.aktivitas,
                l.tanggal AS tanggal_laporan
            FROM evaluasi e
            LEFT JOIN dosen d ON e.id_dosen = d.id_dosen
            LEFT JOIN laporan l ON l.id_laporan = e.id_laporan
            WHERE e.id_mahasiswa = $id
            ORDER BY e.tanggal_evaluasi DESC
        ");

        $data = [];
        while ($row = $q->fetch_assoc())
            $data[] = $row;

        echo json_encode($data);
        exit;
    }

    // evaluasi berdasarkan dosen
    if (isset($_GET['id_dosen'])) {
        $id = intval($_GET['id_dosen']);

        $q = $conn->query("
            SELECT e.*, m.nama as nama_mahasiswa
            FROM evaluasi e
            LEFT JOIN mahasiswa m ON e.id_mahasiswa = m.id_mahasiswa
            WHERE e.id_dosen = $id
            ORDER BY e.tanggal_evaluasi DESC
        ");

        $data = [];
        while ($row = $q->fetch_assoc())
            $data[] = $row;

        echo json_encode($data);
        exit;
    }

    // GET ALL
    $q = $conn->query("
        SELECT 
            e.*, 
            m.nama AS nama_mahasiswa,
            d.nama_dosen,
            l.aktivitas,
            l.tanggal AS tanggal_laporan
        FROM evaluasi e
        LEFT JOIN mahasiswa m ON e.id_mahasiswa = m.id_mahasiswa
        LEFT JOIN dosen d ON e.id_dosen = d.id_dosen
        LEFT JOIN laporan l ON e.id_laporan = l.id_laporan
        ORDER BY e.tanggal_evaluasi DESC
    ");

    $data = [];
    while ($row = $q->fetch_assoc())
        $data[] = $row;

    echo json_encode($data);
    exit;

}

// ================= POST (Tambah) =====================
if ($method === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    $id_laporan = $input['id_laporan'];
    $id_mahasiswa = $input['id_mahasiswa'];
    $id_dosen = $input['id_dosen'];
    $catatan = $input['catatan'];
    $nilai = $input['nilai'];

    $sql = "
        INSERT INTO evaluasi (id_laporan, id_mahasiswa, id_dosen, catatan, nilai)
        VALUES ('$id_laporan', '$id_mahasiswa', '$id_dosen', '$catatan', '$nilai')
    ";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Evaluasi ditambahkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}


// ================= PUT =====================
if ($method === 'PUT') {
    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input['id_evaluasi'];
    $catatan = $input['catatan'];
    $nilai = $input['nilai'];

    $sql = "
        UPDATE evaluasi
        SET catatan='$catatan', nilai='$nilai'
        WHERE id_evaluasi=$id
    ";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Evaluasi diperbarui"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}


// ================= DELETE =====================
if ($method === 'DELETE') {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM evaluasi WHERE id_evaluasi=$id";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Evaluasi dihapus"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}


// fallback
echo json_encode(["status" => "error", "message" => "Method not allowed"]);
exit;
?>