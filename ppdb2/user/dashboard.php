<?php
require_once '../config/init.php';

// Cek jika user belum login
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pendaftar</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>!</h1>
                <nav>
            <ul class="main-nav">
                <li><a href="formulir.php">Lengkapi Formulir Pendaftaran & Upload Dokumen</a></li>
                <li><a href="status.php">Cek Status Seleksi</a></li>
                <li><a href="cetak_bukti.php" target="_blank">Cetak Bukti Pendaftaran</a></li>
                <li><a href="profil.php">Ubah Profil & Password</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
        <hr>
        <div class="card">
            <p>Ini adalah halaman dashboard Anda.</p>
            <p>Langkah selanjutnya adalah melengkapi formulir pendaftaran.</p>
        </div>
    </div>
</body>
</html>