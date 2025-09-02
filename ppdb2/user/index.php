<?php
session_start();
require_once '../koneksi.php';

// Cek jika user tidak login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$query = $koneksi->query($sql);
$user = $query->fetch_assoc();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
</head>
<body>
    <h2>Selamat Datang, <?php echo $user['nama_lengkap']; ?>!</h2>
    <p>Berikut adalah status pendaftaran Anda:</p>

    <h3>Status Pendaftaran: 
        <span style="color:blue; text-transform: uppercase;">
            <?php echo $user['status_pendaftaran']; ?>
        </span>
    </h3>

    <p>Terima kasih telah mendaftar.</p>
    <a href="../logout.php">Logout</a>
</body>
</html>