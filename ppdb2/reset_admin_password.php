<?php
require_once 'config/init.php';

// Password baru yang ingin diatur
$new_password = '123456';

// Hasilkan hash password baru
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Perbarui password di database
$stmt = $koneksi->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "Password admin berhasil diatur ulang menjadi: " . $new_password . "<br>";
    echo "Hash baru di database: " . $hashed_password . "<br>";
    echo "Sekarang coba login dengan username 'admin' dan password '" . $new_password . "'.<br>";
} else {
    echo "Gagal mengatur ulang password admin: " . $stmt->error . "<br>";
}

$stmt->close();
$koneksi->close();
?>