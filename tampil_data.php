<?php
session_start();
include 'db.php';

// Menampilkan semua data dari tabel 'formulir'
$query = "SELECT * FROM formulir ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Periksa apakah query berhasil dijalankan
if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

// Fungsi untuk membuat link preview file
function createPreviewLink($filePath, $linkText) {
    if (empty($filePath)) {
        return "Tidak Ada File";
    }
    // Asumsi path di database sudah lengkap (e.g., uploads/namafile.jpg)
    // atau hanya nama file (e.g., namafile.jpg)
    if (!file_exists($filePath) && !file_exists("uploads/" . basename($filePath))) {
        return "Tidak Ada File";
    }

    $fullPath = basename($filePath);
    return "<a href='uploads/$fullPath' target='_blank'>$linkText</a>";
}


// Fungsi untuk membuat link download formulir (mengikuti kode admin)
function createDownloadLink($id) {
    return "<a href='download_formulir.php?id=$id'>Download</a>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pendaftaran</title>
    <link rel="stylesheet" href="block/tampil_data.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="main-content">
    <h2>Riwayat Pendaftaran</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Daftar</th>
                    <th>Nama Pemohon</th>
                    <th>KTP/NIM</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Tujuan Penelitian</th>
                    <th>Permohonan Data</th>
                    <th>Nomor HP</th>
                    <th>Foto</th>
                    <th>Identitas</th>
                    <th>Surat Permohonan</th>
                    <th>Surat Izin</th>
                    <th>Berkas Lainnya</th>
                    <th>Download Formulir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <?php
                        // Mendefinisikan link preview file
                        // Mengubah nama kolom menjadi 'dokumen' agar sesuai dengan kode admin yang berfungsi
                        $previewFoto = createPreviewLink($row['foto'] ?? '', 'Lihat Foto');
                        $previewIdentitas = createPreviewLink($row['identitas'] ?? '', 'Lihat Identitas');
                        $previewSuratPermohonan = createPreviewLink($row['surat_permohonan'] ?? '', 'Lihat Surat');
                        $previewSuratIzin = createPreviewLink($row['surat_izin'] ?? '', 'Lihat Surat');
                        $previewBerkasLainnya = createPreviewLink($row['dokumen'] ?? '', 'Lihat Berkas'); // <--- PERUBAHAN DI SINI
                        
                        // Mendefinisikan link download formulir
                        $downloadFormulir = createDownloadLink($row['id']);
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
                        <td><?= htmlspecialchars($row['nama'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['nim'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td>
                        <td><?= nl2br(htmlspecialchars($row['tujuanpenelitian'] ?? '')) ?></td>
                        <td>
                            <?php
                                $permohonan_data = explode(', ', $row['permohonan'] ?? '');
                                echo implode('<br>', array_map('htmlspecialchars', $permohonan_data));
                                $permohonan_lain = htmlspecialchars($row['permohonan_lain'] ?? '');
                                if (!empty($permohonan_lain)) {
                                    echo '<br>Yang lain: ' . $permohonan_lain;
                                }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['nomorhp'] ?? '') ?></td>
                        <td><?= $previewFoto ?></td>
                        <td><?= $previewIdentitas ?></td>
                        <td><?= $previewSuratPermohonan ?></td>
                        <td><?= $previewSuratIzin ?></td>
                        <td><?= $previewBerkasLainnya ?></td>
                        <td><?= $downloadFormulir ?></td>
                        <td>
                            <a class="btn-edit" href="edit.php?id=<?= $row['id'] ?>">Edit Formulir</a><br>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Belum ada data pendaftaran.</p>
    <?php endif; ?>
</div>

</body>
</html>