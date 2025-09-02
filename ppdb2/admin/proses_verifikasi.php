<?php
require_once '../config/init.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$pendaftaran_id = $_POST['pendaftaran_id'];

// Proses update status dokumen
if (isset($_POST['update_dokumen'])) {
    $dokumen_id = $_POST['dokumen_id'];
    $status_verifikasi = $_POST['status_verifikasi'];
    $catatan_verifikasi = $_POST['catatan_verifikasi'];

    $stmt = $koneksi->prepare("UPDATE dokumen SET status_verifikasi = ?, catatan_verifikasi = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status_verifikasi, $catatan_verifikasi, $dokumen_id);
    $stmt->execute();
    $stmt->close();
}

// Proses update status seleksi
if (isset($_POST['update_seleksi'])) {
    $status_seleksi = $_POST['status_seleksi'];
    $catatan_admin = $_POST['catatan_admin'];

    $stmt = $koneksi->prepare("UPDATE pendaftaran SET status_seleksi = ?, catatan_admin = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status_seleksi, $catatan_admin, $pendaftaran_id);
    $stmt->execute();
    $stmt->close();
}

$koneksi->close();

// Redirect kembali ke halaman detail dengan pesan sukses
header('Location: detail_pendaftar.php?id=' . $pendaftaran_id . '&status=updated');
exit;
?>