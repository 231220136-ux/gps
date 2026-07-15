<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/koneksi.php';

// Cek Authorization Token
require_once __DIR__ . '/cek_token.php';
cekAuthorization($koneksi);

$id = $_POST['id'] ?? '';

if ($id == '') {
    echo json_encode([
        "status" => "error",
        "message" => "ID tidak dikirim"
    ]);
    exit;
}

$id = intval($id);

$query = mysqli_query(
    $koneksi,
    "DELETE FROM barang WHERE id = $id"
);

if ($query) {
    echo json_encode([
        "status" => "success",
        "message" => "Data berhasil dihapus"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menghapus data: " . mysqli_error($koneksi)
    ]);
}
?>