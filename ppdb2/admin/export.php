<?php
require_once '../config/init.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Nama file untuk diunduh
$filename = "data_pendaftar_" . date('Y-m-d') . ".csv";

// Set header untuk memicu unduhan
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// Buka output stream PHP
$output = fopen('php://output', 'w');

// Tulis baris header CSV
fputcsv($output, [
    'ID Pendaftaran', 'Nama Lengkap', 'Email', 'NIK', 'NISN', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin', 'Alamat', 
    'Asal Sekolah', 'Nilai Rata-rata', 'Nama Ayah', 'Pekerjaan Ayah', 'Penghasilan Ayah', 'Nama Ibu', 'Pekerjaan Ibu', 'Penghasilan Ibu',
    'Status Pendaftaran Form', 'Status Seleksi', 'Catatan Admin'
]);

// Query untuk mengambil semua data
$sql = "SELECT p.id, u.nama_lengkap, u.email, u.nik, p.nisn, p.tempat_lahir, p.tanggal_lahir, p.jenis_kelamin, p.alamat, 
               p.asal_sekolah, p.nilai_rata_rata, p.nama_ayah, p.pekerjaan_ayah, p.penghasilan_ayah, p.nama_ibu, p.pekerjaan_ibu, p.penghasilan_ibu,
               p.status_pendaftaran, p.status_seleksi, p.catatan_admin
        FROM pendaftaran p JOIN users u ON p.user_id = u.id";

// Filter berdasarkan status jika ada
if (isset($_GET['status']) && !empty($_GET['status'])) {
    $status = $koneksi->real_escape_string($_GET['status']);
    $sql .= " WHERE p.status_seleksi = '$status'";
}

$sql .= " ORDER BY u.nama_lengkap ASC";
$query = $koneksi->query($sql);

// Tulis setiap baris data ke file CSV
while ($row = $query->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
$koneksi->close();
exit;
?>