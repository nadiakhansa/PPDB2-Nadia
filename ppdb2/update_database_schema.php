<?php
require_once 'config/init.php';

echo "<h2>Memperbarui Skema Database...</h2>";

// SQL commands to alter the table
$sql_commands = [
    "ALTER TABLE `pendaftaran` ADD `jenjang` ENUM('SMA', 'SMK') NULL DEFAULT NULL AFTER `user_id`;",
    "ALTER TABLE `pendaftaran` ADD `sekolah_pilihan` VARCHAR(100) NULL DEFAULT NULL AFTER `jenjang`;",
    "ALTER TABLE `pendaftaran` ADD `jurusan_pilihan` VARCHAR(100) NULL DEFAULT NULL AFTER `sekolah_pilihan`;"
];

$all_successful = true;
foreach ($sql_commands as $sql) {
    if ($koneksi->query($sql) === TRUE) {
        echo "<p style='color:green;'>Sukses: " . htmlspecialchars($sql) . "</p>";
    } else {
        // Check if the error is "Duplicate column name" which means it's already been run
        if ($koneksi->errno == 1060) { // Error code for Duplicate column name
            echo "<p style='color:orange;'>Peringatan: Kolom sudah ada (Query dilewati): " . htmlspecialchars($sql) . "</p>";
        } else {
            echo "<p style='color:red;'>Error: " . $koneksi->error . " (Query: " . htmlspecialchars($sql) . ")</p>";
            $all_successful = false;
        }
    }
}

if ($all_successful) {
    echo "<h3>Skema database berhasil diperbarui!</h3>";
} else {
    echo "<h3>Terjadi beberapa kesalahan saat memperbarui skema database. Periksa pesan di atas.</h3>";
}

echo "<hr><p style='color:red;'><strong>PENTING:</strong> Hapus file <strong>update_database_schema.php</strong> ini setelah selesai demi keamanan.</p>";

$koneksi->close();
?>