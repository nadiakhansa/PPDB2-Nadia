<?php
require_once 'koneksi.php';

if (isset($_POST['daftar'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah_asal = $_POST['sekolah_asal'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek username sudah ada atau belum
    $check_user = $koneksi->query("SELECT * FROM users WHERE username='$username'");
    if ($check_user->num_rows > 0) {
        echo "<p>Username sudah digunakan! Silakan gunakan username lain.</p>";
        echo "<a href='register.php'>Kembali ke Pendaftaran</a>";
    } else {
        $sql = "INSERT INTO users (nama_lengkap, alamat, jenis_kelamin, agama, sekolah_asal, username, password, role)
                VALUES ('$nama_lengkap', '$alamat', '$jenis_kelamin', '$agama', '$sekolah_asal', '$username', '$password', 'siswa')";
        $query = $koneksi->query($sql);

        if ($query) {
            header('Location: login.php?status=sukses_daftar');
        } else {
            header('Location: register.php?status=gagal');
        }
    }
}
?>