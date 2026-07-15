<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/koneksi.php';

// Cek Authorization Token
require_once __DIR__ . '/cek_token.php';
cekAuthorization($koneksi);

$id = $_POST['id'] ?? '';
$nama_barang = $_POST['nama_barang'] ?? '';
$harga = $_POST['harga'] ?? '';

// Fallback jika dikirim via JSON
if ($id == '') {
    $data = json_decode(file_get_contents("php://input"), true);
    if ($data) {
        $id = $data['id'] ?? '';
        $nama_barang = $data['nama_barang'] ?? '';
        $harga = $data['harga'] ?? '';
    }
}

if ($id == '' || $nama_barang == '' || $harga == '') {
    echo json_encode([
        "status" => "error",
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

$id = intval($id);
$nama_barang = mysqli_real_escape_string($koneksi, $nama_barang);
$harga = intval($harga);

$kode_qr = $_POST['kode_qr'] ?? '';
$latitude = $_POST['latitude'] ?? '';
$longitude = $_POST['longitude'] ?? '';

if ($id == '' && isset($data)) {
    $kode_qr = $data['kode_qr'] ?? '';
    $latitude = $data['latitude'] ?? '';
    $longitude = $data['longitude'] ?? '';
}

$kode_qr = mysqli_real_escape_string($koneksi, $kode_qr);
$latitude = mysqli_real_escape_string($koneksi, $latitude);
$longitude = mysqli_real_escape_string($koneksi, $longitude);

$queryUpdateStr = "UPDATE barang SET nama_barang='$nama_barang', harga=$harga, kode_qr='$kode_qr', latitude='$latitude', longitude='$longitude'";

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $nama_gambar = time() . '_' . uniqid() . '.' . $ext;
    $targetFile = $uploadDir . $nama_gambar;

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
        $nama_gambar_safe = mysqli_real_escape_string($koneksi, $nama_gambar);
        $queryUpdateStr .= ", gambar='$nama_gambar_safe'";
    }
}

$queryUpdateStr .= " WHERE id=$id";

$query = mysqli_query($koneksi, $queryUpdateStr);

if ($query) {
    echo json_encode([
        "status" => "success",
        "message" => "Data berhasil diedit"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal edit data: " . mysqli_error($koneksi)
    ]);
}
?>