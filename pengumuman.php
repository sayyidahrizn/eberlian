<?php
session_start();
include 'db.php';

// Mendapatkan jalur absolut ke folder 'uploads'
$upload_dir = realpath(__DIR__ . '/uploads/');

// Pastikan folder 'uploads' ada
if (!is_dir($upload_dir)) {
    die("Error: Folder 'uploads' tidak ditemukan. Harap buat folder 'uploads' di direktori yang sama dengan file ini.");
}

// Mengambil semua data dari tabel 'formulir'
$result = mysqli_query($conn, "SELECT * FROM formulir ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengumuman</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="block/tampil_data.css">
</head>
<body>

<div class="main-content">
    <h2>Pengumuman</h2>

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
                <th>Status</th>
                <th class="centered">Download Persetujuan</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
                <td><?= htmlspecialchars($row['nama'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['nim'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td>
                <td><?= nl2br(htmlspecialchars($row['tujuanpenelitian'] ?? '')) ?></td>
                <td><?= nl2br(htmlspecialchars($row['permohonan'] ?? '')) ?></td>
                <td><?= nl2br(htmlspecialchars($row['status'] ?? '')) ?></td>
                <td class="centered">
                    <?php
                    $suratPersetujuanPath = $row['surat_persetujuan'] ?? '';
                    if (!empty($suratPersetujuanPath)) {
                        $suratUrlPath = 'uploads/surat_persetujuan/' . htmlspecialchars($suratPersetujuanPath);
                        $fullSuratPath = __DIR__ . '/uploads/surat_persetujuan/' . $suratPersetujuanPath;

                        if (file_exists($fullSuratPath)) {
                            echo "<a class='btn-download' href='" . $suratUrlPath . "' target='_blank'>Download</a>";
                        } else {
                            echo "<span>-</span>";
                        }
                    } else {
                        echo "<span>-</span>";
                    }
                    ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
