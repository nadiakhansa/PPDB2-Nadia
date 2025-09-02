<?php
require_once 'config/init.php';

// Set tanggal buka ke kemarin dan tanggal tutup ke 1 bulan dari sekarang
$tgl_buka = date('Y-m-d H:i:s', strtotime('-1 day'));
$tgl_tutup = date('Y-m-d H:i:s', strtotime('+1 month'));

// Update pengaturan di database
$stmt = $koneksi->prepare("UPDATE pengaturan SET tgl_buka = ?, tgl_tutup = ? WHERE id = 1");
$stmt->bind_param("ss", $tgl_buka, $tgl_tutup);

if ($stmt->execute()) {
    echo "<h2>Pengaturan Tanggal Pendaftaran Diperbarui</h2>";
    echo "<p>Pendaftaran sekarang diatur untuk dibuka.</p>";
    echo "<p><strong>Tanggal Buka:</strong> " . $tgl_buka . "</p>";
    echo "<p><strong>Tanggal Tutup:</strong> " . $tgl_tutup . "</p>";
    echo "<p>Silakan <a href='index.php'>kembali ke halaman utama</a> untuk melihat link registrasi.</p>";
} else {
    echo "<h2>Error</h2>";
    echo "<p>Gagal memperbarui pengaturan tanggal.</p>";
}

$stmt->close();
$koneksi->close();
?>