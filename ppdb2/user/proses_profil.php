<?php
require_once '../config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Proses update profil
if (isset($_POST['update_profil'])) {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);

    if (empty($nama_lengkap) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: profil.php?error=Data tidak valid.');
        exit;
    }

    // Cek apakah email baru sudah digunakan oleh user lain
    $stmt = $koneksi->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        header('Location: profil.php?error=Email sudah digunakan oleh akun lain.');
        exit;
    }
    $stmt->close();

    // Update data
    $stmt_update = $koneksi->prepare("UPDATE users SET nama_lengkap = ?, email = ? WHERE id = ?");
    $stmt_update->bind_param("ssi", $nama_lengkap, $email, $user_id);
    if ($stmt_update->execute()) {
        // Update session
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        $_SESSION['email'] = $email;
        header('Location: profil.php?success=Profil berhasil diperbarui.');
    } else {
        header('Location: profil.php?error=Gagal memperbarui profil.');
    }
    $stmt_update->close();
}

// Proses update password
elseif (isset($_POST['update_password'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password_baru = $_POST['konfirmasi_password_baru'];

    if ($password_baru !== $konfirmasi_password_baru) {
        header('Location: profil.php?error=Konfirmasi password baru tidak cocok.');
        exit;
    }
    if (strlen($password_baru) < 6) {
        header('Location: profil.php?error=Password baru minimal 6 karakter.');
        exit;
    }

    // Verifikasi password lama
    $stmt = $koneksi->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $hashed_password = $result['password'];
    $stmt->close();

    if (password_verify($password_lama, $hashed_password)) {
        // Update password baru
        $new_hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
        $stmt_update = $koneksi->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt_update->bind_param("si", $new_hashed_password, $user_id);
        if ($stmt_update->execute()) {
            header('Location: profil.php?success=Password berhasil diganti.');
        } else {
            header('Location: profil.php?error=Gagal mengganti password.');
        }
        $stmt_update->close();
    } else {
        header('Location: profil.php?error=Password lama salah.');
        exit;
    }
}

else {
    header('Location: profil.php');
}

$koneksi->close();
?>