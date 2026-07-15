<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/koneksi.php';

// Ambil semua barang beserta harganya
// Jika ada kolom stok, kita kalikan harga * stok untuk nilai gudang
// Jika tidak ada, kita gunakan harga saja sebagai nilai
$query = mysqli_query($koneksi, "SELECT nama_barang, harga FROM barang ORDER BY harga DESC");

if (!$query) {
    echo json_encode([
        "status"  => "error",
        "message" => "Query gagal: " . mysqli_error($koneksi)
    ]);
    exit;
}

$labels = [];
$values = [];

while ($row = mysqli_fetch_assoc($query)) {
    $labels[] = $row['nama_barang'];
    $values[] = (int) $row['harga'];
}

echo json_encode([
    "status" => "success",
    "labels" => $labels,
    "values" => $values
]);

mysqli_close($koneksi);
?>
