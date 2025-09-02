<?php
require_once '../config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data pendaftaran yang sudah ada
$stmt = $koneksi->prepare("SELECT * FROM pendaftaran WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$pendaftaran = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Ambil data dokumen yang sudah diupload
$stmt_doc = $koneksi->prepare("SELECT jenis_dokumen, nama_file, status_verifikasi FROM dokumen WHERE pendaftaran_id = ?");
$stmt_doc->bind_param("i", $pendaftaran['id']);
$stmt_doc->execute();
$dokumen = $stmt_doc->get_result()->fetch_all(MYSQLI_ASSOC);
$docs_by_type = array_column($dokumen, null, 'jenis_dokumen');
$stmt_doc->close();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <a href="dashboard.php">Kembali ke Dashboard</a>
        <h1>Formulir Pendaftaran Siswa Baru</h1>
        <p>Lengkapi semua data di bawah ini dengan benar. Anda dapat menyimpan data secara bertahap.</p>

        <?php 
        if(isset($_GET['success'])) {
            echo '<p class="message success">' . htmlspecialchars($_GET['success']) . '</p>';
        }
        if(isset($_GET['error'])) {
            echo '<p class="message error">' . htmlspecialchars($_GET['error']) . '</p>';
        }
        ?>

        <form action="proses_formulir.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="pendaftaran_id" value="<?php echo $pendaftaran['id']; ?>">

            <div class="card">
                <h3>Data Pribadi</h3>
                <p>Nama Lengkap: <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong></p>
                <p>Email: <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong></p>
                <div class="form-group">
                    <label>NISN:</label>
                    <input type="text" name="nisn" value="<?php echo htmlspecialchars($pendaftaran['nisn'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Tempat Lahir:</label>
                    <input type="text" name="tempat_lahir" value="<?php echo htmlspecialchars($pendaftaran['tempat_lahir'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir:</label>
                    <input type="date" name="tanggal_lahir" value="<?php echo htmlspecialchars($pendaftaran['tanggal_lahir'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin:</label>
                    <select name="jenis_kelamin">
                        <option value="" disabled <?php echo empty($pendaftaran['jenis_kelamin']) ? 'selected' : ''; ?>>-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" <?php echo (($pendaftaran['jenis_kelamin'] ?? '') == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php echo (($pendaftaran['jenis_kelamin'] ?? '') == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap:</label>
                    <textarea name="alamat" rows="4"><?php echo htmlspecialchars($pendaftaran['alamat'] ?? ''); ?></textarea>
                </div>
            </div>

            <div class="card">
                <h3>Data Akademik</h3>
                <div class="form-group">
                    <label>Asal Sekolah:</label>
                    <input type="text" name="asal_sekolah" value="<?php echo htmlspecialchars($pendaftaran['asal_sekolah'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Nilai Rata-rata Rapor (Semester 1-5):</label>
                    <input type="number" step="0.01" name="nilai_rata_rata" value="<?php echo htmlspecialchars($pendaftaran['nilai_rata_rata'] ?? ''); ?>">
                </div>
            </div>

            <div class="card">
                <h3>Pilihan Sekolah & Jurusan</h3>
                <div class="form-group">
                    <label for="jenjang">Pilih Jenjang:</label>
                    <select id="jenjang" name="jenjang">
                        <option value="" disabled <?php echo empty($pendaftaran['jenjang']) ? 'selected' : ''; ?>>-- Pilih Jenjang --</option>
                        <option value="SMA" <?php echo (($pendaftaran['jenjang'] ?? '') == 'SMA') ? 'selected' : ''; ?>>SMA</option>
                        <option value="SMK" <?php echo (($pendaftaran['jenjang'] ?? '') == 'SMK') ? 'selected' : ''; ?>>SMK</option>
                    </select>
                </div>
                <div class="form-group" id="sekolah_group" style="display: none;">
                    <label for="sekolah_pilihan">Pilih Sekolah:</label>
                    <select id="sekolah_pilihan" name="sekolah_pilihan"></select>
                </div>
                <div class="form-group" id="jurusan_group" style="display: none;">
                    <label for="jurusan_pilihan">Pilih Jurusan:</label>
                    <select id="jurusan_pilihan" name="jurusan_pilihan"></select>
                </div>
            </div>

            <div class="card">
                <h3>Data Orang Tua</h3>
                <div class="form-group">
                    <label>Nama Ayah:</label>
                    <input type="text" name="nama_ayah" value="<?php echo htmlspecialchars($pendaftaran['nama_ayah'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Pekerjaan Ayah:</label>
                    <input type="text" name="pekerjaan_ayah" value="<?php echo htmlspecialchars($pendaftaran['pekerjaan_ayah'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Penghasilan Ayah:</label>
                    <input type="text" name="penghasilan_ayah" value="<?php echo htmlspecialchars($pendaftaran['penghasilan_ayah'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Nama Ibu:</label>
                    <input type="text" name="nama_ibu" value="<?php echo htmlspecialchars($pendaftaran['nama_ibu'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Pekerjaan Ibu:</label>
                    <input type="text" name="pekerjaan_ibu" value="<?php echo htmlspecialchars($pendaftaran['pekerjaan_ibu'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Penghasilan Ibu:</label>
                    <input type="text" name="penghasilan_ibu" value="<?php echo htmlspecialchars($pendaftaran['penghasilan_ibu'] ?? ''); ?>">
                </div>
            </div>

            <div class="card">
                <h3>Upload Dokumen (PDF/JPG/PNG, max 2MB)</h3>
                <?php 
                function display_upload($field, $label, $docs_by_type) {
                    $html = '<div class="form-group"><label>' . $label . '</label><input type="file" name="' . $field . '"></div>';
                    if (isset($docs_by_type[$field])) {
                        $doc = $docs_by_type[$field];
                        $html .= '<p class="message info"><em>File terupload: <a href="' . BASE_URL . 'uploads/' . htmlspecialchars($doc['nama_file']) . '" target="_blank">' . htmlspecialchars($doc['nama_file']) . '</a> (Status: ' . htmlspecialchars($doc['status_verifikasi']) . ')</em></p>';
                    }
                    return $html;
                }
                echo display_upload('kartu_keluarga', 'Kartu Keluarga', $docs_by_type);
                echo display_upload('akta_lahir', 'Akta Lahir', $docs_by_type);
                echo display_upload('raport', 'Scan Raport (Semester 1-5)', $docs_by_type);
                echo display_upload('ijazah', 'Scan Ijazah/SKL', $docs_by_type);
                echo display_upload('pas_foto', 'Pas Foto (3x4)', $docs_by_type);
                ?>
            </div>

            <button type="submit" name="simpan_data">Simpan Data Pendaftaran</button>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenjangSelect = document.getElementById('jenjang');
        const sekolahGroup = document.getElementById('sekolah_group');
        const sekolahSelect = document.getElementById('sekolah_pilihan');
        const jurusanGroup = document.getElementById('jurusan_group');
        const jurusanSelect = document.getElementById('jurusan_pilihan');

        const data = {
            SMA: ['SMA N 1 Banjarnegara', 'SMA N 1 Bawang', 'SMA N 1 Wanadadi'],
            SMK: {
                sekolah: ['SMK N 1 Bawang', 'SMK N 2 Bawang'],
                jurusan: ['PPLG', 'TJKT', 'AKL', 'TE', 'MPLB', 'Busana']
            }
        };

        // Simpan pilihan yang sudah ada dari database
        const selectedJenjang = '<?php echo $pendaftaran["jenjang"] ?? ""; ?>';
        const selectedSekolah = '<?php echo $pendaftaran["sekolah_pilihan"] ?? ""; ?>';
        const selectedJurusan = '<?php echo $pendaftaran["jurusan_pilihan"] ?? ""; ?>';

        function updateForm() {
            const jenjang = jenjangSelect.value;

            // Reset dan sembunyikan semua pilihan
            sekolahSelect.innerHTML = '<option value="">-- Pilih Sekolah --</option>';
            jurusanSelect.innerHTML = '<option value="">-- Pilih Jurusan --</option>';
            sekolahGroup.style.display = 'none';
            jurusanGroup.style.display = 'none';

            if (jenjang === 'SMA') {
                sekolahGroup.style.display = 'block';
                data.SMA.forEach(sekolah => {
                    const option = new Option(sekolah, sekolah);
                    if (sekolah === selectedSekolah) option.selected = true;
                    sekolahSelect.add(option);
                });
            } else if (jenjang === 'SMK') {
                sekolahGroup.style.display = 'block';
                jurusanGroup.style.display = 'block';
                data.SMK.sekolah.forEach(sekolah => {
                    const option = new Option(sekolah, sekolah);
                    if (sekolah === selectedSekolah) option.selected = true;
                    sekolahSelect.add(option);
                });
                data.SMK.jurusan.forEach(jurusan => {
                    const option = new Option(jurusan, jurusan);
                    if (jurusan === selectedJurusan) option.selected = true;
                    jurusanSelect.add(option);
                });
            }
        }

        jenjangSelect.addEventListener('change', updateForm);

        // Panggil sekali saat load untuk mengisi form jika data sudah ada
        if (selectedJenjang) {
            updateForm();
        }
    });
    </script>
</body>
</html>
