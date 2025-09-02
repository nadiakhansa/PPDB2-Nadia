<?php
require_once '../config/init.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $password = $_POST['password'];

    // Validasi dasar
    if (empty($username) || empty($nama_lengkap) || empty($password)) {
        header('Location: manajemen_admin.php?error=Semua field harus diisi');
        exit;
    }

    // Cek username sudah ada
    $stmt_check = $koneksi->prepare("SELECT id FROM admins WHERE username = ?");
    $stmt_check->bind_param("s", $username);
    $stmt_check->execute();
    $stmt_check->store_result();
    if ($stmt_check->num_rows > 0) {
        header('Location: manajemen_admin.php?error=Username sudah digunakan');
        exit;
    }
    $stmt_check->close();

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert admin baru
    $stmt = $koneksi->prepare("INSERT INTO admins (username, nama_lengkap, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $nama_lengkap, $hashed_password);
    
    if ($stmt->execute()) {
        header('Location: manajemen_admin.php?status=sukses');
    } else {
        header('Location: manajemen_admin.php?error=Gagal menambahkan admin');
    }

    $stmt->close();
    $koneksi->close();
} else {
    header('Location: manajemen_admin.php');
}
?>