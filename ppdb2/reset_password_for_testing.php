<?php
require_once 'config/init.php';

// --- KONFIGURASI ---
// Ganti dengan email akun yang ingin Anda reset passwordnya.
$email_to_reset = 'user@example.com'; 

// Ganti dengan password baru yang Anda inginkan.
$new_password = 'password123'; 
// -------------------

// Hash password baru
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update password di database
$stmt = $koneksi->prepare("UPDATE users SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $hashed_password, $email_to_reset);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "<h2>Password Reset Berhasil</h2>";
        echo "<p>Password untuk akun dengan email <strong>" . htmlspecialchars($email_to_reset) . "</strong> telah berhasil direset.</p>";
        echo "<p>Password baru Anda adalah: <strong>" . htmlspecialchars($new_password) . "</strong></p>";
        echo "<p><a href=\"login.php\">Klik di sini untuk login</a></p>";
    } else {
        echo "<h2>Reset Gagal</h2>";
        echo "<p>Tidak ada akun yang ditemukan dengan email <strong>" . htmlspecialchars($email_to_reset) . "</strong>.</p>";
        echo "<p>Pastikan Anda telah mendaftarkan akun dengan email tersebut dan periksa kembali ejaan di dalam file ini.</p>";
    }
} else {
    echo "<h2>Error</h2>";
    echo "<p>Terjadi kesalahan saat menjalankan query update: " . $stmt->error . "</p>";
}

$stmt->close();
$koneksi->close();

echo "<hr>";
echo "<p style=\"color:red;\"><strong>PERINGATAN:</strong> Segera hapus file <strong>reset_password_for_testing.php</strong> ini setelah Anda berhasil login demi keamanan.</p>";

?>