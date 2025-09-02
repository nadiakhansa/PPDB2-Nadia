<?php
require_once '../config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil semua data pendaftar
$sql = "SELECT u.*, p.*, p.id as pendaftaran_id FROM pendaftaran p JOIN users u ON p.user_id = u.id WHERE u.id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$pendaftar = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$pendaftar) {
    echo "Data pendaftaran tidak ditemukan.";
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pendaftaran - <?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="print-hidden">Kembali ke Dashboard</a>
        <h1>Bukti Pendaftaran</h1>
        <h2>Penerimaan Peserta Didik Baru Online</h2>
        <hr>
        <table>
            <tr><td colspan="2" class="message info"><strong>Data Akun</strong></td></tr>
            <tr><td class="label">Nama Lengkap</td><td>: <?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></td></tr>
            <tr><td class="label">NIK</td><td>: <?php echo htmlspecialchars($pendaftar['nik']); ?></td></tr>
            <tr><td class="label">Email</td><td>: <?php echo htmlspecialchars($pendaftar['email']); ?></td></tr>
            
            <tr><td colspan="2" class="message info"><strong>Data Pribadi & Akademik</strong></td></tr>
            <tr><td class="label">NISN</td><td>: <?php echo htmlspecialchars($pendaftar['nisn']); ?></td></tr>
            <tr><td class="label">Tempat, Tanggal Lahir</td><td>: <?php echo htmlspecialchars($pendaftar['tempat_lahir']) . ', ' . date('d F Y', strtotime($pendaftar['tanggal_lahir'])); ?></td></tr>
            <tr><td class="label">Jenis Kelamin</td><td>: <?php echo htmlspecialchars($pendaftar['jenis_kelamin']); ?></td></tr>
            <tr><td class="label">Alamat</td><td>: <?php echo htmlspecialchars($pendaftar['alamat']); ?></td></tr>
            <tr><td class="label">Asal Sekolah</td><td>: <?php echo htmlspecialchars($pendaftar['asal_sekolah']); ?></td></tr>
            <tr><td class="label">Nilai Rata-rata</td><td>: <?php echo htmlspecialchars($pendaftar['nilai_rata_rata']); ?></td></tr>

            <tr><td colspan="2" class="message info"><strong>Data Orang Tua</strong></td></tr>
            <tr><td class="label">Nama Ayah</td><td>: <?php echo htmlspecialchars($pendaftar['nama_ayah']); ?></td></tr>
            <tr><td class="label">Pekerjaan Ayah</td><td>: <?php echo htmlspecialchars($pendaftar['pekerjaan_ayah']); ?></td></tr>
            <tr><td class="label">Penghasilan Ayah</td><td>: <?php echo htmlspecialchars($pendaftar['penghasilan_ayah']); ?></td></tr>
            <tr><td class="label">Nama Ibu</td><td>: <?php echo htmlspecialchars($pendaftar['nama_ibu']); ?></td></tr>
            <tr><td class="label">Pekerjaan Ibu</td><td>: <?php echo htmlspecialchars($pendaftar['pekerjaan_ibu']); ?></td></tr>
            <tr><td class="label">Penghasilan Ibu</td><td>: <?php echo htmlspecialchars($pendaftar['penghasilan_ibu']); ?></td></tr>
        </table>

        <p style="margin-top: 30px;">Ini adalah bukti pendaftaran Anda. Harap simpan dengan baik. Status kelulusan akan diumumkan kemudian.</p>
        <p style="text-align: right; margin-top: 50px;">Panitia PPDB</p>
    </div>

    <a href="#" class="print-button" onclick="window.print(); return false;">Cetak/Simpan PDF</a>

</body>