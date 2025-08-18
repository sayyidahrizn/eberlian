<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran</title>
    <link rel="stylesheet" href="block/form.css">
</head>
<body>

<div class="form-wrapper">
    <h2 class="form-title">Formulir Pendaftaran</h2>

    <form method="POST" action="proses.php" enctype="multipart/form-data">
        <input type="hidden" name="aksi" value="tambah">

        <div class="form-group">
            <label for="nama">Nama Pemohon:</label>
            <input type="text" id="nama" name="nama" required>
        </div>

        <div class="form-group">
            <label for="nim">Nomor KTP/ NIM:</label>
            <input type="text" id="nim" name="nim" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        
        <div class="form-group">
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="tujuanpenelitian">Tujuan Penelitian:</label>
            <textarea id="tujuanpenelitian" name="tujuanpenelitian" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="nomorhp">Nomor HP:</label>
            <input type="text" id="nomorhp" name="nomorhp" required>
        </div>
        
        <div class="form-group">
            <div>
                <input type="checkbox" id="permohonan" name="permohonan[]" value="permohonan">
                <label for="permohonan">Permohonan</label>
            </div>
            <div>
                <input type="checkbox" id="salinan-putusan" name="permohonan[]" value="salinan putusan">
                <label for="salinan-putusan">Salinan Putusan</label>
            </div>
            <div>
                <input type="checkbox" id="wawancara" name="permohonan[]" value="wawancara">
                <label for="wawancara">Wawancara</label>
            </div>
            <div>
                <input type="checkbox" id="permohonan-lain" name="permohonan[]" value="Yang lain">
                <label for="permohonan-lain">Yang lain</label>
            </div>
            <input type="text" id="input-lain" name="permohonan_lain" placeholder="Sebutkan permohonan lain" disabled>
        </div>

        <div class="form-group">
            <label for="foto">Foto Pemohon(JPG/JPEG/PNG):</label>
            <input type="file" id="foto" name="foto" accept=".jpg, .jpeg, .png">
        </div>

        <div class="form-group">
            <label for="identitas">Identitas Pemohon (KTP/Kartu Mahasiswa - JPG/JPEG/PNG):</label>
            <input type="file" id="identitas" name="identitas" accept=".jpg, .jpeg, .png" required>
        </div>

        <div class="form-group">
            <label for="surat_permohonan">Surat Permohonan Peneltian (PDF, DOC, DOCX):</label>
            <input type="file" id="surat_permohonan" name="surat_permohonan" accept=".pdf, .doc, .docx">
        </div>

        <div class="form-group">
            <label for="surat_izin">Surat Izin Penelitian dari Universitas (PDF, DOC, DOCX):</label>
            <input type="file" id="surat_izin" name="surat_izin" accept=".pdf, .doc, .docx">
        </div>

        <div class="form-group">
            <label for="dokumen">Proposal Penelitian (PDF, DOC, DOCX, XLS, XLSX):</label>
            <input type="file" id="dokumen" name="dokumen" accept=".pdf, .doc, .docx, .xls, .xlsx">
        </div>
        
        <button type="submit" class="submit-btn">Kirim</button>
                <a href="index.html" class="submit-btn" style="text-align:center; display:inline-block; margin-top:10px; background:#ccc; color:#000;">Batal</a>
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