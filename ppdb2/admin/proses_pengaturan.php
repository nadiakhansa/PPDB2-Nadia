<?php
require_once '../config/init.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $tgl_buka = $_POST['tgl_buka'];
    $tgl_tutup = $_POST['tgl_tutup'];
    $kuota = $_POST['kuota'];
    $pengumuman = $_POST['pengumuman'];

    $stmt = $koneksi->prepare("UPDATE pengaturan SET tahun_ajaran = ?, tgl_buka = ?, tgl_tutup = ?, kuota = ?, pengumuman = ? WHERE id = ?");
    $stmt->bind_param("sssisi", $tahun_ajaran, $tgl_buka, $tgl_tutup, $kuota, $pengumuman, $id);
    
    if ($stmt->execute()) {
        header('Location: pengaturan.php?status=sukses');
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $koneksi->close();
} else {
    header('Location: pengaturan.php');
}
?>