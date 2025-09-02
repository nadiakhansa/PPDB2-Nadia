<?php
require_once '../config/init.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Ambil data pendaftar dengan atau tanpa filter pencarian
$search_query = "";
$base_sql = "SELECT u.nama_lengkap, u.email, p.id as pendaftaran_id, p.asal_sekolah, p.nilai_rata_rata, p.status_seleksi 
             FROM pendaftaran p JOIN users u ON p.user_id = u.id";

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search = $koneksi->real_escape_string($_GET['q']);
    $search_query = " WHERE u.nama_lengkap LIKE '%$search%' OR u.nik LIKE '%$search%' OR p.asal_sekolah LIKE '%$search%'";
}

$query = $koneksi->query($base_sql . $search_query . " ORDER BY u.nama_lengkap ASC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Data Pendaftar</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Manajemen Data Pendaftar</h1>
        
        <nav>
            <ul class="main-nav">
                <li><a href="dashboard.php">Dashboard Statistik</a></li>
                <li><a href="pendaftar.php"><b>Manajemen Pendaftar</b></a></li>
                <li><a href="pengaturan.php">Pengaturan PPDB</a></li>
                <li><a href="manajemen_admin.php">Manajemen Admin</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>

        <div class="card">
            <h2>Filter & Ekspor</h2>
            <form method="GET" action="pendaftar.php" class="search-form">
                <div class="form-group">
                    <input type="text" name="q" placeholder="Cari Nama, NIK, atau Sekolah Asal..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                </div>
                <button type="submit" class="button info">Cari</button>
                <?php if (isset($_GET['q']) && !empty($_GET['q'])): ?>
                    <a href="pendaftar.php" class="button">Reset</a>
                <?php endif; ?>
            </form>

            <div class="export-options">
                <span class="export-label">Ekspor Data:</span>
                <div class="export-buttons">
                    <a href="export.php" class="button success">Semua (CSV)</a>
                    <a href="export.php?status=diterima" class="button info">Diterima (CSV)</a>
                    <a href="export.php?status=tidak_diterima" class="button error">Tidak Diterima (CSV)</a>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Data Pendaftar</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Asal Sekolah</th>
                        <th>Nilai Rata-rata</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($query->num_rows > 0): ?>
                        <?php $no = 1; while($row = $query->fetch_assoc()): ?>
                        <tr>
                            <td data-label="No"><?php echo $no++; ?></td>
                            <td data-label="Nama Lengkap"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td data-label="Asal Sekolah"><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                            <td data-label="Nilai Rata-rata"><?php echo htmlspecialchars($row['nilai_rata_rata']); ?></td>
                            <td data-label="Status"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $row['status_seleksi']))); ?></td>
                            <td data-label="Tindakan">
                                <a href="detail_pendaftar.php?id=<?php echo $row['pendaftaran_id']; ?>" class="button-small info">Lihat Detail</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center;">Tidak ada data pendaftar yang cocok dengan pencarian Anda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
