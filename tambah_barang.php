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

$nama_barang = $_POST['nama_barang'] ?? '';
$harga = $_POST['harga'] ?? '';
$kode_qr = $_POST['kode_qr'] ?? '';
$latitude = $_POST['latitude'] ?? '';
$longitude = $_POST['longitude'] ?? '';

if ($nama_barang == '' || $harga == '') {
    echo json_encode([
        "status" => "error",
        "message" => "Nama barang dan harga wajib diisi"
    ]);
    exit;
}

// Handle upload gambar
$nama_gambar = '';
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/uploads/';

    // Buat folder uploads jika belum ada
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $nama_gambar = time() . '_' . uniqid() . '.' . $ext;
    $targetFile = $uploadDir . $nama_gambar;

    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal upload gambar"
        ]);
        exit;
    }
}

$nama_barang = mysqli_real_escape_string($koneksi, $nama_barang);
$harga = intval($harga);
$nama_gambar = mysqli_real_escape_string($koneksi, $nama_gambar);
$kode_qr = mysqli_real_escape_string($koneksi, $kode_qr);
$latitude = mysqli_real_escape_string($koneksi, $latitude);
$longitude = mysqli_real_escape_string($koneksi, $longitude);

$query = mysqli_query(
    $koneksi,
    "INSERT INTO barang (nama_barang, harga, gambar, kode_qr, latitude, longitude) VALUES ('$nama_barang', $harga, '$nama_gambar', '$kode_qr', '$latitude', '$longitude')"
);

if ($query) {
    echo json_encode([
        "status" => "success",
        "message" => "Data berhasil ditambahkan"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal tambah data: " . mysqli_error($koneksi)
    ]);
}
?>