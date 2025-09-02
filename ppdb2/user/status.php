<?php
require_once '../config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data pendaftaran
$stmt = $koneksi->prepare("SELECT * FROM pendaftaran WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$pendaftaran = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Ambil data dokumen
$stmt_doc = $koneksi->prepare("SELECT * FROM dokumen WHERE pendaftaran_id = ?");
$stmt_doc->bind_param("i", $pendaftaran['id']);
$stmt_doc->execute();
$dokumen = $stmt_doc->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_doc->close();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pendaftaran</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <a href="dashboard.php">Kembali ke Dashboard</a>
        <h1>Status Pendaftaran Anda</h1>

        <div class="card">
            <h3>Status Seleksi Keseluruhan</h3>
            <p style="font-size: 1.2em;">
                Status Anda: 
                <strong style="text-transform: uppercase;">
                    <?php echo htmlspecialchars(str_replace('_', ' ', $pendaftaran['status_seleksi'])); ?>
                </strong>
            </p>
            <?php if (!empty($pendaftaran['catatan_admin'])): ?>
                <p class="message info"><strong>Catatan dari Admin:</strong> <?php echo htmlspecialchars($pendaftaran['catatan_admin']); ?></p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Status Verifikasi Dokumen</h3>
            <?php if (count($dokumen) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Jenis Dokumen</th>
                        <th>Status Verifikasi</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dokumen as $doc): ?>
                    <tr>
                        <td><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $doc['jenis_dokumen']))); ?></td>
                        <td><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $doc['status_verifikasi']))); ?></td>
                        <td><?php echo htmlspecialchars($doc['catatan_verifikasi']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p class="message info">Anda belum mengunggah dokumen apapun.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>