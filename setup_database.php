<?php
/**
 * setup_database.php
 * Jalankan sekali dengan membuka script ini di browser
 * Script ini membuat tabel users & barang secara otomatis.
 */

require_once __DIR__ . '/koneksi.php';
$conn = $koneksi;

$results = [];

// ─── Tabel users ─────────────────────────────────────────
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    token    VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB";

if (mysqli_query($conn, $sql_users)) {
    $results[] = ['ok', 'Tabel <b>users</b> siap.'];
} else {
    $results[] = ['err', 'Gagal buat tabel users: ' . mysqli_error($conn)];
}

// Insert admin jika belum ada (password: 12345)
$hash = password_hash('12345', PASSWORD_DEFAULT);
$esc  = mysqli_real_escape_string($conn, $hash);
mysqli_query($conn, "INSERT IGNORE INTO users (username, password) VALUES ('admin', '$esc')");
$results[] = ['ok', 'User <b>admin</b> (password: <code>12345</code>) siap.'];

// ─── Tabel barang ─────────────────────────────────────────
$sql_barang = "CREATE TABLE IF NOT EXISTS barang (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100)  NOT NULL,
    harga       INT           NOT NULL DEFAULT 0,
    gambar      VARCHAR(255)  DEFAULT ''
) ENGINE=InnoDB";

if (mysqli_query($conn, $sql_barang)) {
    $results[] = ['ok', 'Tabel <b>barang</b> siap.'];
} else {
    $results[] = ['err', 'Gagal buat tabel barang: ' . mysqli_error($conn)];
}

// Insert data contoh jika tabel kosong
$cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM barang"));
if ((int)$cek['total'] === 0) {
    $sample = [
        ['Pensil', 3000],
        ['Buku Tulis', 5000],
        ['Pulpen', 4000],
        ['Penghapus', 2000],
        ['Penggaris', 6000]
    ];
    foreach ($sample as $row) {
        $nama = mysqli_real_escape_string($conn, $row[0]);
        mysqli_query($conn, "INSERT INTO barang (nama_barang, harga) VALUES ('$nama', {$row[1]})");
    }
    $results[] = ['ok', '5 data contoh barang berhasil dimasukkan.'];
} else {
    $results[] = ['info', 'Tabel barang sudah memiliki data (' . $cek['total'] . ' baris), data contoh dilewati.'];
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Setup Database</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f9fafb; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; padding: 3rem 1rem; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 2rem; max-width: 500px; width: 100%; }
        h1 { font-size: 1.2rem; font-weight: 700; color: #111827; margin-bottom: 1.5rem; }
        .item { display: flex; align-items: flex-start; gap: 0.6rem; padding: 0.65rem 0; border-bottom: 1px solid #f3f4f6; font-size: 0.9rem; }
        .item:last-child { border-bottom: none; }
        .icon { font-size: 1rem; margin-top: 1px; }
        .ok   .icon::before { content: '✅'; }
        .err  .icon::before { content: '❌'; }
        .info .icon::before { content: 'ℹ️'; }
        .ok   { color: #065f46; }
        .err  { color: #b91c1c; }
        .info { color: #1e3a5f; }
        .actions { margin-top: 1.5rem; display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .btn { padding: 0.55rem 1.25rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem; font-weight: 600; }
        .btn-primary { background: #1a73e8; color: #fff; }
        .btn-primary:hover { background: #1557b0; }
        .btn-secondary { background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
        .btn-secondary:hover { background: #e5e7eb; }
        code { background: #f3f4f6; padding: 0.1em 0.4em; border-radius: 4px; font-size: 0.85em; }
    </style>
</head>
<body>
<div class="card">
    <h1>🗄️ Setup Database — db_toko</h1>

    <?php foreach ($results as $r): ?>
        <div class="item <?= $r[0] ?>">
            <span class="icon"></span>
            <span><?= $r[1] ?></span>
        </div>
    <?php endforeach; ?>

    <div class="actions">
        <a href="index.html" class="btn btn-primary">→ Buka Aplikasi</a>
        <a href="login.html" class="btn btn-secondary">Login Dulu</a>
    </div>
</div>
</body>
</html>
