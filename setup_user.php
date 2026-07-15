<?php
// Script RESET: Hapus user lama dan buat ulang dengan hash yang benar
// Buka di browser URL script ini

require_once __DIR__ . '/koneksi.php';

// Buat tabel users jika belum ada
$createTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    token VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB";

mysqli_query($koneksi, $createTable);
echo "1. Tabel users OK<br>";

// HAPUS user admin yang lama (agar tidak ada hash yang salah)
mysqli_query($koneksi, "DELETE FROM users WHERE username = 'admin'");
echo "2. User admin lama dihapus<br>";

// Buat hash baru
$passwordAsli = "12345";
$hashedPassword = password_hash($passwordAsli, PASSWORD_DEFAULT);
echo "3. Hash baru dibuat: " . $hashedPassword . "<br>";   

// Insert user baru dengan prepared statement agar aman
$stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $username_val, $hashedPassword);
$username_val = "admin";
mysqli_stmt_execute($stmt);
echo "4. User admin baru berhasil dibuat<br>";

// Verifikasi langsung
$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username = 'admin'");
$row = mysqli_fetch_assoc($cek);
echo "<br><strong>== VERIFIKASI ==</strong><br>";
echo "Username di DB: " . $row['username'] . "<br>";
echo "Hash di DB: " . $row['password'] . "<br>";

if (password_verify($passwordAsli, $row['password'])) {
    echo "<br><span style='color:green;font-size:20px'>✅ password_verify('12345') = BERHASIL!</span><br>";
    echo "<br>Silakan login dengan:<br>";
    echo "<strong>Username: admin</strong><br>";
    echo "<strong>Password: 12345</strong><br>";
} else {
    echo "<br><span style='color:red;font-size:20px'>❌ password_verify GAGAL</span><br>";
}

echo "<br><br><a href='login.html' style='color:blue;font-size:18px'>➡️ Ke halaman Login</a>";
?>
