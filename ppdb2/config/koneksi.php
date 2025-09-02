<?php
// File ini bertanggung jawab untuk membuat koneksi ke database.

// Memanggil definisi konstanta koneksi (host, user, pass, dbname)
require_once 'database.php';

// Membuat objek koneksi mysqli
$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Periksa koneksi
if ($koneksi->connect_error) {
    die("Koneksi Gagal: " . $koneksi->connect_error);
}

?>