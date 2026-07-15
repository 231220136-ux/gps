<?php
header('Content-Type: application/json');

require_once __DIR__ . '/koneksi.php';

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$kode_qr = isset($_GET['kode_qr']) ? $_GET['kode_qr'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$whereClause = "";
if ($kode_qr != '') {
    $kode_qr = mysqli_real_escape_string($koneksi, $kode_qr);
    $whereClause = "WHERE kode_qr = '$kode_qr'";
} elseif ($cari != '') {
    $cari = mysqli_real_escape_string($koneksi, $cari);
    $whereClause = "WHERE nama_barang LIKE '%$cari%'";
}

$queryCount = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang $whereClause");
$totalData = mysqli_fetch_assoc($queryCount)['total'];
$totalPages = $totalData > 0 ? ceil($totalData / $limit) : 1;

$query = mysqli_query($koneksi, "SELECT * FROM barang $whereClause ORDER BY id ASC LIMIT $offset, $limit");

if (!$query) {
    die(json_encode([
        "status" => "error",
        "message" => mysqli_error($koneksi)
    ]));
}

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data,
    "total_pages" => $totalPages,
    "current_page" => $page
]);
?>