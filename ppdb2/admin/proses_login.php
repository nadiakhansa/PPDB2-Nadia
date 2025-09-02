<?php
require_once '../config/init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        header('Location: index.php?error=Username dan password harus diisi');
        exit;
    }

    $stmt = $koneksi->prepare("SELECT id, password, nama_lengkap FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password, $nama_lengkap);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_username'] = $username;
            $_SESSION['admin_nama'] = $nama_lengkap;
            header('Location: dashboard.php');
            exit;
        } else {
            header('Location: index.php?error=Username atau password salah');
            exit;
        }
    } else {
        header('Location: index.php?error=Username atau password salah');
        exit;
    }
    $stmt->close();
    $koneksi->close();
} else {
    header('Location: index.php');
}
?>