<?php
require_once '../config/init.php';

if (!isset($_SESSION['admin_id']) || !isset($_GET['id'])) {
    header('Location: pendaftar.php');
    exit;
}

$pendaftaran_id = (int)$_GET['id'];

// Ambil semua data pendaftar
$sql = "SELECT u.*, p.* FROM pendaftaran p JOIN users u ON p.user_id = u.id WHERE p.id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $pendaftaran_id);
$stmt->execute();
$pendaftar = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$pendaftar) {
    echo "Data pendaftar tidak ditemukan.";
    exit;
}

// Ambil dokumen
$stmt_doc = $koneksi->prepare("SELECT * FROM dokumen WHERE pendaftaran_id = ?");
$stmt_doc->bind_param("i", $pendaftaran_id);
$stmt_doc->execute();
$dokumen = $stmt_doc->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_doc->close();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pendaftar</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <p><a href="dashboard.php">Kembali ke Dashboard</a></p>
        <a href="pendaftar.php">Kembali ke Daftar Pendaftar</a>
        <h1>Detail Pendaftar: <?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></h1>
        
        <?php if(isset($_GET['status'])): ?>
            <p class="message success"><b>Status berhasil diperbarui!</b></p>
        <?php endif; ?>

        <div class="card">
            <h3>Data Akun</h3>
            <p>Email: <?php echo htmlspecialchars($pendaftar['email']); ?></p>
            <p>NIK: <?php echo htmlspecialchars($pendaftar['nik']); ?></p>
        </div>

        <div class="card">
            <h3>Data Pribadi & Akademik</h3>
            <p>NISN: <?php echo htmlspecialchars($pendaftar['nisn']); ?></p>
            <p>Tempat, Tanggal Lahir: <?php echo htmlspecialchars($pendaftar['tempat_lahir']) . ', ' . date('d F Y', strtotime($pendaftar['tanggal_lahir'])); ?></p>
            <p>Jenis Kelamin: <?php echo htmlspecialchars($pendaftar['jenis_kelamin']); ?></p>
            <p>Alamat: <?php echo htmlspecialchars($pendaftar['alamat']); ?></p>
            <p>Asal Sekolah: <?php echo htmlspecialchars($pendaftar['asal_sekolah']); ?></p>
            <p>Nilai Rata-rata: <?php echo htmlspecialchars($pendaftar['nilai_rata_rata']); ?></p>
        </div>

        <div class="card">
            <h3>Pilihan Sekolah & Jurusan</h3>
            <?php if (!empty($pendaftar['jenjang'])): ?>
                <p>Jenjang: <strong><?php echo htmlspecialchars($pendaftar['jenjang']); ?></strong></p>
                <p>Sekolah Pilihan: <strong><?php echo htmlspecialchars($pendaftar['sekolah_pilihan']); ?></strong></p>
                <?php if ($pendaftar['jenjang'] == 'SMK'): ?>
                    <p>Jurusan Pilihan: <strong><?php echo htmlspecialchars($pendaftar['jurusan_pilihan']); ?></strong></p>
                <?php endif; ?>
            <?php else: ?>
                <p><em>Pendaftar belum melengkapi pilihan jenjang/sekolah.</em></p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Data Orang Tua</h3>
            <p>Nama Ayah: <?php echo htmlspecialchars($pendaftar['nama_ayah']); ?></p>
            <p>Pekerjaan Ayah: <?php echo htmlspecialchars($pendaftar['pekerjaan_ayah']); ?></p>
            <p>Penghasilan Ayah: <?php echo htmlspecialchars($pendaftar['penghasilan_ayah']); ?></p>
            <p>Nama Ibu: <?php echo htmlspecialchars($pendaftar['nama_ibu']); ?></p>
            <p>Pekerjaan Ibu: <?php echo htmlspecialchars($pendaftar['pekerjaan_ibu']); ?></p>
            <p>Penghasilan Ibu: <?php echo htmlspecialchars($pendaftar['penghasilan_ibu']); ?></p>
        </div>

        <div class="card">
            <h3>Verifikasi Dokumen</h3>
            <table>
                <thead>
                    <tr>
                        <th>Jenis Dokumen</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($dokumen as $doc): ?>
                    <form action="proses_verifikasi.php" method="POST">
                        <input type="hidden" name="pendaftaran_id" value="<?php echo $pendaftaran_id; ?>">
                        <input type="hidden" name="dokumen_id" value="<?php echo $doc['id']; ?>">
                        <tr>
                            <td><?php echo htmlspecialchars(ucfirst(str_replace('_',' ',$doc['jenis_dokumen']))); ?></td>
                            <td><a href="<?php echo BASE_URL . 'uploads/' . htmlspecialchars($doc['nama_file']); ?>" target="_blank">Lihat File</a></td>
                            <td>
                                <select name="status_verifikasi">
                                    <option value="belum_diperiksa" <?php if($doc['status_verifikasi'] == 'belum_diperiksa') echo 'selected'; ?>>Belum Diperiksa</option>
                                    <option value="valid" <?php if($doc['status_verifikasi'] == 'valid') echo 'selected'; ?>>Valid</option>
                                    <option value="tidak_valid" <?php if($doc['status_verifikasi'] == 'tidak_valid') echo 'selected'; ?>>Tidak Valid</option>
                                </select>
                            </td>
                            <td><input type="text" name="catatan_verifikasi" placeholder="Catatan jika tidak valid..." value="<?php echo htmlspecialchars($doc['catatan_verifikasi']); ?>"></td>
                            <td><button type="submit" name="update_dokumen">Update</button></td>
                        </tr>
                    </form>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3>Penentuan Status Kelulusan</h3>
            <form action="proses_verifikasi.php" method="POST">
                <input type="hidden" name="pendaftaran_id" value="<?php echo $pendaftaran_id; ?>">
                <div class="form-group">
                    <label>Status Seleksi:</label>
                    <select name="status_seleksi">
                        <option value="belum_diverifikasi" <?php if($pendaftar['status_seleksi'] == 'belum_diverifikasi') echo 'selected'; ?>>Belum Diverifikasi</option>
                        <option value="diterima" <?php if($pendaftar['status_seleksi'] == 'diterima') echo 'selected'; ?>>Diterima</option>
                        <option value="tidak_diterima" <?php if($pendaftar['status_seleksi'] == 'tidak_diterima') echo 'selected'; ?>>Tidak Diterima</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Catatan untuk Pendaftar (jika ada):</label>
                    <textarea name="catatan_admin" rows="4" cols="50"><?php echo htmlspecialchars($pendaftar['catatan_admin']); ?></textarea>
                </div>
                <button type="submit" name="update_seleksi">Simpan Status Seleksi</button>
            </form>
        </div>

    </div>
</body>