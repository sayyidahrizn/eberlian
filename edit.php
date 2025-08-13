<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}
$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM formulir WHERE id = $id"));
if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pendaftar</title>
    <link rel="stylesheet" href="block/form.css">
</head>
<body>

<div class="form-wrapper">
    <h2 class="form-title">Edit Data Pendaftar</h2>

    <form method="POST" action="proses.php">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">

        <div class="form-group">
            <label>Nama Pemohon:</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nomor KTP/ NIM:</label>
            <input type="text" name="nim" value="<?= htmlspecialchars($data['nim']) ?>" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Alamat:</label>
            <textarea name="alamat" required><?= htmlspecialchars($data['alamat']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Tujuan Penelitian:</label>
            <textarea name="tujuanpenelitian" required><?= htmlspecialchars($data['tujuanpenelitian']) ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Permohonan Data:</label>
            <textarea name="permohonan" required><?= htmlspecialchars($data['permohonan']) ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Permohonan Lainnya:</label>
            <input type="text" name="permohonan_lain" value="<?= htmlspecialchars($data['permohonan_lain']) ?>">
        </div>

        <div class="form-group">
            <label>No Hp:</label>
            <input type="text" name="nomorhp" required value="<?= htmlspecialchars($data['nomorhp']) ?>">
        </div>
        
        <button type="submit" class="submit-btn">Simpan Perubahan</button>
        <a href="tampil_dataAdmin.php" class="submit-btn" style="text-align:center; display:inline-block; margin-top:10px; background:#ccc; color:#000;">Batal</a>
        <!-- <a href="tampil_data.php" class="submit-btn" style="text-align:center; display:inline-block; margin-top:10px; background:#ccc; color:#000;">Batal</a> -->
    </form>
</div>

</body>
</html>