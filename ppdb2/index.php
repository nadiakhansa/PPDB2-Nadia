<?php require_once 'config/init.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang di PPDB Online</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Sistem Penerimaan Peserta Didik Baru</h1>
        <hr>
        <div class="card">
            <?php
                // Ambil data pengaturan
                $query = $koneksi->query("SELECT * FROM pengaturan WHERE id = 1");
                $pengaturan = $query->fetch_assoc();

                // Tampilkan informasi pendaftaran
                echo "<p>" . $pengaturan['pengumuman'] . "</p>";
                echo "<p><strong>Tahun Ajaran:</strong> " . htmlspecialchars($pengaturan['tahun_ajaran']) . "</p>";
                echo "<p><strong>Pendaftaran Dibuka:</strong> " . date('d F Y', strtotime($pengaturan['tgl_buka'])) . " s/d " . date('d F Y', strtotime($pengaturan['tgl_tutup'])) . "</p>";

                // Logika baru untuk memeriksa apakah pendaftaran dibuka (menggunakan timestamp)
                $tgl_buka_ts = strtotime($pengaturan['tgl_buka']);
                $tgl_tutup_ts = strtotime($pengaturan['tgl_tutup'] . ' 23:59:59'); // Pendaftaran berlaku sampai akhir hari tanggal tutup
                $sekarang_ts = time();

                if ($sekarang_ts >= $tgl_buka_ts && $sekarang_ts <= $tgl_tutup_ts) {
                    echo "<p class=\"message success\"><strong>Pendaftaran sedang dibuka!</strong></p>";
                    echo "<p><a href=\"register.php\">Buat Akun Pendaftar</a></p>";
                } else {
                    echo "<p class=\"message info\"><strong>Pendaftaran sudah ditutup atau belum dibuka.</strong></p>";
                }
            ?>
            <p><a href="login.php">Login untuk Pendaftar</a></p>
            <p><a href="admin/">Login untuk Admin</a></p>
        </div>
    </div>
</body>
</html>