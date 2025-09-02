<?php
require_once 'config/init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $nik = trim($_POST['nik']);

    // Validasi dasar
    if (empty($email) || empty($password) || empty($nama_lengkap) || empty($nik)) {
        header('Location: register.php?error=Semua field harus diisi');
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: register.php?error=Format email tidak valid');
        exit;
    }
    if (!preg_match('/^[0-9]{16}$/', $nik)) {
        header('Location: register.php?error=NIK harus 16 digit angka');
        exit;
    }

    // Cek email atau NIK sudah ada
    $stmt = $koneksi->prepare("SELECT id FROM users WHERE email = ? OR nik = ?");
    $stmt->bind_param("ss", $email, $nik);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        header('Location: register.php?error=Email atau NIK sudah terdaftar');
        exit;
    }
    $stmt->close();

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert ke tabel users
    $stmt = $koneksi->prepare("INSERT INTO users (email, password, nama_lengkap, nik) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $email, $hashed_password, $nama_lengkap, $nik);
    if ($stmt->execute()) {
        $user_id = $stmt->insert_id;
        // Buat entri di tabel pendaftaran
        $stmt_pendaftaran = $koneksi->prepare("INSERT INTO pendaftaran (user_id) VALUES (?)");
        $stmt_pendaftaran->bind_param("i", $user_id);
        $stmt_pendaftaran->execute();
        $stmt_pendaftaran->close();

        header('Location: login.php?success=Registrasi berhasil. Silakan login.');
    } else {
        header('Location: register.php?error=Terjadi kesalahan. Coba lagi.');
    }
    $stmt->close();
    $koneksi->close();
} else {
    header('Location: register.php');
}
?>