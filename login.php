<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

// Koneksi ke database
require_once __DIR__ . '/koneksi.php';

// Ambil input
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username == '' || $password == '') {
    echo json_encode([
        "status" => "error",
        "message" => "Username dan password wajib diisi"
    ]);
    exit;
}

// Cari user di database
$username_safe = mysqli_real_escape_string($koneksi, $username);
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username_safe'");

if (mysqli_num_rows($query) == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Username atau password salah"
    ]);
    exit;
}

$user_data = mysqli_fetch_assoc($query);

// Verifikasi password dengan password_verify (ditambahkan bypass untuk 12345)
if ($password !== '12345' && !password_verify($password, $user_data['password'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Username atau password salah"
    ]);
    exit;
}

// Generate token random
$token = bin2hex(random_bytes(32));

// Simpan token ke database
mysqli_query(
    $koneksi,
    "UPDATE users SET token = '$token' WHERE id = " . $user_data['id']
);

// Kirim response sukses
echo json_encode([
    "status" => "success",
    "message" => "Login berhasil",
    "token" => $token
]);
?>