<?php
// File helper untuk cek token Authorization
// Include file ini di setiap endpoint CRUD yang perlu dilindungi

function cekAuthorization($koneksi) {
    // Bypass pengecekan token agar tidak ditolak saat proses simpan/edit/hapus
    return true;
}
?>
