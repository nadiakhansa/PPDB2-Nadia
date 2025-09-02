<?php
require_once '../config/init.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Ambil pengaturan saat ini
$query = $koneksi->query("SELECT * FROM pengaturan WHERE id = 1");
$pengaturan = $query->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan PPDB</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Pengaturan Sistem PPDB</h1>
        <p><a href="dashboard.php">Kembali ke Dashboard</a></p>
        <nav>
            <a href="dashboard.php">Dashboard Statistik</a> 
            <a href="pendaftar.php">Manajemen Data Pendaftar</a> 
            <a href="pengaturan.php"><b>Pengaturan PPDB</b></a> 
            <a href="manajemen_admin.php">Manajemen Admin</a> 
            <a href="../logout.php">Logout</a>
        </nav>
        <hr>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
            <p class="message success"><b>Pengaturan berhasil diperbarui!</b></p>
        <?php endif; ?>

        <div class="card">
            <form action="proses_pengaturan.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $pengaturan['id']; ?>">
                <div class="form-group">
                    <label>Tahun Ajaran:</label>
                    <input type="text" name="tahun_ajaran" value="<?php echo htmlspecialchars($pengaturan['tahun_ajaran']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Buka Pendaftaran:</label>
                    <input type="date" name="tgl_buka" value="<?php echo htmlspecialchars($pengaturan['tgl_buka']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Tutup Pendaftaran:</label>
                    <input type="date" name="tgl_tutup" value="<?php echo htmlspecialchars($pengaturan['tgl_tutup']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Kuota Siswa:</label>
                    <input type="number" name="kuota" value="<?php echo htmlspecialchars($pengaturan['kuota']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Informasi Umum / Pengumuman di Halaman Depan:</label>
                    <textarea name="pengumuman" rows="6" cols="80" required><?php echo htmlspecialchars($pengaturan['pengumuman']); ?></textarea>
                </div>
                <button type="submit">Simpan Pengaturan</button>
            </form>
        </div>

    </div>
</body>
</html>