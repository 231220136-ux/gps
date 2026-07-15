<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Authorization, Content-Type');

require_once __DIR__ . '/koneksi.php';

// ─── Ambil Token (dari Header ATAU Query String) ────
$authHeader = '';
if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
} elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
    $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
} else if (function_exists('getallheaders')) {
    $headers = getallheaders();
    $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
}

$token = '';

// Prioritas 1: Authorization: Bearer <token>
if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
    $token = trim($matches[1]);
}

// Prioritas 2: ?token=... (untuk tab baru / window.open)
if (empty($token) && isset($_GET['token'])) {
    $token = trim($_GET['token']);
}

// ─── Validasi Token ke Database ─────────────────────
$username = 'Admin';

if (!empty($token)) {
    $tokenEsc = mysqli_real_escape_string($koneksi, $token);
    $cekUser  = mysqli_query($koneksi, "SELECT id, username FROM users WHERE token = '$tokenEsc' LIMIT 1");

    if ($cekUser && mysqli_num_rows($cekUser) > 0) {
        $userRow  = mysqli_fetch_assoc($cekUser);
        $username = $userRow['username'];
    }
    // Jika token tidak cocok di DB → tetap lanjut (sesuai pola cek_token.php project ini)
}

// Catatan: sesuai cek_token.php yang ada, pengecekan token di-bypass (return true)
// sehingga endpoint ini juga mengizinkan akses selama token ada di localStorage


// ─── Ambil Semua Data Barang ───────────────────────
$query = mysqli_query($koneksi, "SELECT id, nama_barang, harga, gambar FROM barang ORDER BY id ASC");

if (!$query) {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal mengambil data: " . mysqli_error($koneksi)
    ]);
    exit;
}

$data        = [];
$totalHarga  = 0;
$hargaMax    = null;
$hargaMin    = null;

while ($row = mysqli_fetch_assoc($query)) {
    $harga = (int)$row['harga'];

    $data[] = [
        "id"          => (int)$row['id'],
        "nama_barang" => $row['nama_barang'],
        "harga"       => $harga,
        "gambar"      => $row['gambar']
    ];

    $totalHarga += $harga;

    if ($hargaMax === null || $harga > $hargaMax) $hargaMax = $harga;
    if ($hargaMin === null || $harga < $hargaMin) $hargaMin = $harga;
}

$jumlahItem    = count($data);
$hargaRataRata = $jumlahItem > 0 ? round($totalHarga / $jumlahItem) : 0;

// ─── Response JSON ─────────────────────────────────
echo json_encode([
    "status"   => "success",
    "username" => $username,
    "data"     => $data,
    "agregat"  => [
        "total_item"     => $jumlahItem,
        "total_harga"    => $totalHarga,
        "harga_tertinggi"=> $hargaMax ?? 0,
        "harga_terendah" => $hargaMin ?? 0,
        "harga_rata_rata"=> $hargaRataRata
    ],
    "generated_at" => date('d F Y, H:i') . ' WIB'
]);
?>
