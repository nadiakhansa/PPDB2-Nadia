<?php
require_once 'config/init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['email']); // Menggunakan email sebagai username
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        header('Location: index.php?error=Email dan password harus diisi');
        exit;
    }

    $stmt = $koneksi->prepare("SELECT id, password, nama_lengkap FROM users WHERE email = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password, $nama_lengkap);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['email'] = $username;
            $_SESSION['nama_lengkap'] = $nama_lengkap;
            header('Location: user/dashboard.php');
            exit;
        } else {
            header('Location: index.php?error=Email atau password salah');
            exit;
        }
    } else {
        header('Location: index.php?error=Email atau password salah');
        exit;
    }
    $stmt->close();
    $koneksi->close();
} else {
    header('Location: index.php');
}
?>