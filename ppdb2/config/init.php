<?php
// Mulai session
session_start();

// Sertakan file koneksi database yang sebenarnya
require_once 'koneksi.php';

// URL dasar aplikasi
define('BASE_URL', 'http://localhost/ppdb2/');

// Direktori untuk upload file
define('UPLOAD_DIR', $_SERVER['DOCUMENT_ROOT'] . '/ppdb2/uploads/');

?>