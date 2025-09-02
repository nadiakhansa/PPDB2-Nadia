<?php
require_once '../config/init.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . 'admin/index.php');
    exit;
}

// Ambil statistik
$total_pendaftar = $koneksi->query("SELECT COUNT(id) as total FROM users")->fetch_assoc()['total'];
$diterima = $koneksi->query("SELECT COUNT(id) as total FROM pendaftaran WHERE status_seleksi = 'diterima'")->fetch_assoc()['total'];
$tidak_diterima = $koneksi->query("SELECT COUNT(id) as total FROM pendaftaran WHERE status_seleksi = 'tidak_diterima'")->fetch_assoc()['total'];
$belum_diverifikasi = $koneksi->query("SELECT COUNT(id) as total FROM pendaftaran WHERE status_seleksi = 'belum_diverifikasi'")->fetch_assoc()['total'];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>!</h1>
        <nav>
            <a href="dashboard.php"><b>Dashboard Statistik</b></a> 
            <a href="pendaftar.php">Manajemen Data Pendaftar</a> 
            <a href="pengaturan.php">Pengaturan PPDB</a> 
            <a href="manajemen_admin.php">Manajemen Admin</a> 
            <a href="../index.php">Kembali ke Halaman Utama</a>
            <a href="../logout.php">Logout</a>
        </nav>
        <hr>
        <h2>Dashboard Statistik</h2>
        <div class="card">
            <div class="stats-box">
                <h3><?php echo $total_pendaftar; ?></h3>
                <p>Total Pendaftar</p>
            </div>
            <div class="stats-box">
                <h3><?php echo $diterima; ?></h3>
                <p>Diterima</p>
            </div>
            <div class="stats-box">
                <h3><?php echo $tidak_diterima; ?></h3>
                <p>Tidak Diterima</p>
            </div>
            <div class="stats-box">
                <h3><?php echo $belum_diverifikasi; ?></h3>
                <p>Belum Diverifikasi</p>
            </div>
        </div>
    </div>
</body>
</html>