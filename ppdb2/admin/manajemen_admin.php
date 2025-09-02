<?php
require_once '../config/init.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Ambil daftar admin
$admins = $koneksi->query("SELECT id, username, nama_lengkap FROM admins ORDER BY username ASC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Manajemen Admin</h1>
        <p><a href="dashboard.php">Kembali ke Dashboard</a></p>
        <nav>
            <a href="dashboard.php">Dashboard Statistik</a> 
            <a href="pendaftar.php">Manajemen Data Pendaftar</a> 
            <a href="pengaturan.php">Pengaturan PPDB</a> 
            <a href="manajemen_admin.php"><b>Manajemen Admin</b></a> 
            <a href="../logout.php">Logout</a>
        </nav>
        <hr>

        <div class="card">
            <h3>Daftar Admin Saat Ini</h3>
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($admin = $admins->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($admin['username']); ?></td>
                        <td><?php echo htmlspecialchars($admin['nama_lengkap']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3>Tambah Admin Baru</h3>
            <?php if(isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
                <p class="message success"><b>Admin baru berhasil ditambahkan!</b></p>
            <?php elseif(isset($_GET['error'])): ?>
                <p class="message error"><b><?php echo htmlspecialchars($_GET['error']); ?></b></p>
            <?php endif; ?>

            <form action="proses_tambah_admin.php" method="POST">
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap:</label>
                    <input type="text" name="nama_lengkap" required>
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit">Tambah Admin</button>
            </form>
        </div>

    </div>
</body>
</html>