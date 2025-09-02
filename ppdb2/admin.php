<?php
session_start();
require_once 'koneksi.php';

// Cek jika user tidak login atau bukan admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

if(isset($_GET['status']) && $_GET['status'] == 'sukses_update'){
    echo "<p style='color:green;'>Status pendaftaran siswa berhasil diubah.</p>";
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }
    </style>
</head>
<body>
    <h2>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
    <p>Ini adalah halaman admin untuk mengelola pendaftaran siswa baru.</p>
    <a href="logout.php">Logout</a>

    <h3>Data Calon Siswa</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Agama</th>
                <th>Sekolah Asal</th>
                <th>Status Pendaftaran</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM users WHERE role = 'siswa' ORDER BY id DESC";
            $query = $koneksi->query($sql);
            $no = 1;
            while ($siswa = $query->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $siswa['nama_lengkap'] . "</td>";
                echo "<td>" . $siswa['alamat'] . "</td>";
                echo "<td>" . $siswa['jenis_kelamin'] . "</td>";
                echo "<td>" . $siswa['agama'] . "</td>";
                echo "<td>" . $siswa['sekolah_asal'] . "</td>";
                echo "<td>" . ucfirst($siswa['status_pendaftaran']) . "</td>";
                echo "<td>";
                if ($siswa['status_pendaftaran'] == 'pending') {
                    echo "<a href='update_status.php?id=".$siswa['id']."&status=diterima'>Terima</a> | ";
                    echo "<a href='update_status.php?id=".$siswa['id']."&status=ditolak'>Tolak</a>";
                } else {
                    echo "-";
                }
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>