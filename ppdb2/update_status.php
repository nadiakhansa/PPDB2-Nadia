<?php
session_start();
require_once 'koneksi.php';

// Cek jika user tidak login atau bukan admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    // Validasi status
    if ($status == 'diterima' || $status == 'ditolak') {
        $sql = "UPDATE users SET status_pendaftaran = '$status' WHERE id = $id AND role = 'siswa'";
        $query = $koneksi->query($sql);

        if ($query) {
            header('Location: admin.php?status=sukses_update');
        } else {
            echo "Gagal memperbarui status.";
        }
    } else {
        echo "Status tidak valid.";
    }
} else {
    header('Location: admin.php');
}
?>