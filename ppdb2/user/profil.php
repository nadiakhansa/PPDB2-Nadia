<?php
require_once '../config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$stmt = $koneksi->prepare("SELECT email, nama_lengkap, nik FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Profil & Password</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <a href="dashboard.php">Kembali ke Dashboard</a>
        <h1>Ubah Profil & Password</h1>

        <?php 
        if(isset($_GET['success'])) {
            echo '<p class="message success"><b>' . htmlspecialchars($_GET['success']) . '</b></p>';
        }
        if(isset($_GET['error'])) {
            echo '<p class="message error"><b>' . htmlspecialchars($_GET['error']) . '</b></p>';
        }
        ?>

        <div class="card">
            <h3>Ubah Data Profil</h3>
            <form action="proses_profil.php" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap:</label>
                    <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label>NIK:</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['nik']); ?>" disabled>
                    <em>(NIK tidak dapat diubah)</em>
                </div>
                <button type="submit" name="update_profil">Simpan Perubahan Profil</button>
            </form>
        </div>

        <div class="card">
            <h3>Ubah Password</h3>
            <form action="proses_profil.php" method="POST">
                <div class="form-group">
                    <label>Password Lama:</label>
                    <input type="password" name="password_lama" required>
                </div>
                <div class="form-group">
                    <label>Password Baru:</label>
                    <input type="password" name="password_baru" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password Baru:</label>
                    <input type="password" name="konfirmasi_password_baru" required>
                </div>
                <button type="submit" name="update_password">Ganti Password</button>
            </form>
        </div>
    </div>
</body>
</html>