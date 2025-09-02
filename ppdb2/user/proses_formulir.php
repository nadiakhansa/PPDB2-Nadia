<?php
require_once '../config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

if (isset($_POST['simpan_data'])) {
    $user_id = $_SESSION['user_id'];
    $pendaftaran_id = $_POST['pendaftaran_id'];

    // Update data pendaftaran (data teks)
    $stmt = $koneksi->prepare("UPDATE pendaftaran SET jenjang=?, sekolah_pilihan=?, jurusan_pilihan=?, nisn=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?, alamat=?, asal_sekolah=?, nilai_rata_rata=?, nama_ayah=?, pekerjaan_ayah=?, penghasilan_ayah=?, nama_ibu=?, pekerjaan_ibu=?, penghasilan_ibu=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sssssssssdssssssii", 
        $_POST['jenjang'], $_POST['sekolah_pilihan'], $_POST['jurusan_pilihan'],
        $_POST['nisn'], $_POST['tempat_lahir'], $_POST['tanggal_lahir'], $_POST['jenis_kelamin'], $_POST['alamat'], 
        $_POST['asal_sekolah'], $_POST['nilai_rata_rata'], $_POST['nama_ayah'], $_POST['pekerjaan_ayah'], 
        $_POST['penghasilan_ayah'], $_POST['nama_ibu'], $_POST['pekerjaan_ibu'], $_POST['penghasilan_ibu'], 
        $pendaftaran_id, $user_id
    );
    $stmt->execute();
    $stmt->close();

    // Proses upload dokumen
    $dokumen_fields = ['kartu_keluarga', 'akta_lahir', 'raport', 'ijazah', 'pas_foto'];
    foreach ($dokumen_fields as $field) {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] == UPLOAD_ERR_OK) {
            $file = $_FILES[$field];
            $file_name = $file['name'];
            $file_tmp = $file['tmp_name'];
            $file_size = $file['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

            if (in_array($file_ext, $allowed_ext) && $file_size <= 2097152) { // 2MB
                $new_file_name = $user_id . '_' . $field . '_' . time() . '.' . $file_ext;
                $destination = UPLOAD_DIR . $new_file_name;

                if (move_uploaded_file($file_tmp, $destination)) {
                    // Cek apakah sudah ada, jika ya UPDATE, jika tidak INSERT
                    $stmt_check = $koneksi->prepare("SELECT id FROM dokumen WHERE pendaftaran_id = ? AND jenis_dokumen = ?");
                    $stmt_check->bind_param("is", $pendaftaran_id, $field);
                    $stmt_check->execute();
                    $result = $stmt_check->get_result();
                    $existing_doc = $result->fetch_assoc();
                    $stmt_check->close();

                    if ($existing_doc) {
                        $stmt_doc = $koneksi->prepare("UPDATE dokumen SET nama_file = ?, status_verifikasi = 'belum_diperiksa' WHERE id = ?");
                        $stmt_doc->bind_param("si", $new_file_name, $existing_doc['id']);
                    } else {
                        $stmt_doc = $koneksi->prepare("INSERT INTO dokumen (pendaftaran_id, jenis_dokumen, nama_file) VALUES (?, ?, ?)");
                        $stmt_doc->bind_param("iss", $pendaftaran_id, $field, $new_file_name);
                    }
                    $stmt_doc->execute();
                    $stmt_doc->close();
                }
            }
        }
    }

    header('Location: formulir.php?success=Data berhasil disimpan.');
    exit;
} else {
    header('Location: formulir.php');
    exit;
}
?>