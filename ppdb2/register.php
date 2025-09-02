<?php require_once 'config/init.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Akun Pendaftar</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Formulir Registrasi Akun</h2>
        <p>Silakan isi data berikut untuk membuat akun.</p>
        
        <?php 
        if(isset($_GET['error'])) {
            echo '<p class="message error">' . htmlspecialchars($_GET['error']) . '</p>';
        }
        ?>

        <div class="card">
            <form action="proses_register.php" method="POST">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap:</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" required>
                </div>
                <div class="form-group">
                    <label for="nik">NIK (Nomor Induk Kependudukan):</label>
                    <input type="text" id="nik" name="nik" required pattern="[0-9]{16}" title="NIK harus terdiri dari 16 angka">
                </div>
                <button type="submit">Registrasi</button>
            </form>
        </div>
        <p style="text-align: center; margin-top: 20px;"><a href="index.php">Kembali ke Halaman Utama</a></p>
    </div>
</body>
</html>