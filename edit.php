<?php
session_start();
include 'db.php';

// Cek apakah ID pendaftar ada di URL
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "ID pendaftar tidak ditemukan.";
    header("Location: tampil_dataAdmin.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data pendaftar dari database berdasarkan ID
$query = "SELECT * FROM formulir WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Jika data tidak ditemukan, alihkan kembali
if (!$data) {
    $_SESSION['error'] = "Data pendaftar tidak ditemukan.";
    header("Location: tampil_dataAdmin.php");
    exit;
}

// Persiapkan data permohonan untuk diisi ke formulir
$permohonan_data = explode(', ', $data['permohonan_data']);
$permohonan_lain_value = '';
$permohonan_lain_checked = false;

// Cek apakah ada permohonan 'Yang lain'
foreach ($permohonan_data as $key => $permohonan) {
    if (strpos($permohonan, 'Yang lain: ') === 0) {
        $permohonan_lain_checked = true;
        $permohonan_lain_value = substr($permohonan, strlen('Yang lain: '));
        unset($permohonan_data[$key]); // Hapus dari array utama
        break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Formulir</title>
    <link rel="stylesheet" href="block/form.css">
</head>
<body>

<div class="form-wrapper">
    <h2 class="form-title">Edit Data Pendaftar</h2>

    <form method="POST" action="proses.php" enctype="multipart/form-data">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">
        
        <?php if (isset($_SERVER['HTTP_REFERER'])): ?>
            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($_SERVER['HTTP_REFERER']) ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nama">Nama Pemohon:</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>

        <div class="form-group">
            <label for="nim">Nomor KTP/ NIM:</label>
            <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($data['nim']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" required><?= htmlspecialchars($data['alamat']) ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="tujuanpenelitian">Tujuan Penelitian:</label>
            <textarea id="tujuanpenelitian" name="tujuanpenelitian" required><?= htmlspecialchars($data['tujuanpenelitian']) ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="nomorhp">Nomor HP:</label>
            <input type="text" id="nomorhp" name="nomorhp" value="<?= htmlspecialchars($data['nomorhp']) ?>" required>
        </div>
        
        <div class="form-group">
            <div>
                <label for="permohonan">
                    <input type="checkbox" id="permohonan" name="permohonan_data[]" value="permohonan"
                        <?= in_array('permohonan', $permohonan_data) ? 'checked' : '' ?>>
                    Permohonan
                </label>
            </div>
            <div>
                <label for="salinan-putusan">
                    <input type="checkbox" id="salinan-putusan" name="permohonan_data[]" value="salinan putusan"
                        <?= in_array('salinan putusan', $permohonan_data) ? 'checked' : '' ?>>
                    Salinan Putusan
                </label>
            </div>
            <div>
                <label for="wawancara">
                    <input type="checkbox" id="wawancara" name="permohonan_data[]" value="wawancara"
                        <?= in_array('wawancara', $permohonan_data) ? 'checked' : '' ?>>
                    Wawancara
                </label>
            </div>
            <div>
                <label for="permohonan-lain">
                    <input type="checkbox" id="permohonan-lain" name="permohonan_data[]" value="Yang lain"
                        <?= $permohonan_lain_checked ? 'checked' : '' ?>>
                    Yang lain
                </label>
            </div>
            <input type="text" id="input-lain" name="permohonan_lain" placeholder="Sebutkan permohonan lain"
                value="<?= htmlspecialchars($permohonan_lain_value) ?>"
                <?= !$permohonan_lain_checked ? 'disabled' : '' ?>>
        </div>

        <button type="submit" class="submit-btn">Simpan Perubahan</button>
        <a href="tampil_dataAdmin.php" class="submit-btn" style="text-align:center; display:inline-block; margin-top:10px; background:#ccc; color:#000;">Batal</a>
    </form>
</div>

<script>
    document.getElementById('permohonan-lain').addEventListener('change', function() {
        document.getElementById('input-lain').disabled = !this.checked;
        if (!this.checked) {
            document.getElementById('input-lain').value = '';
        }
    });
</script>

</body>
</html>