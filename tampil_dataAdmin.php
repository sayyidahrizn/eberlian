<?php
session_start();
include 'db.php';

// Pastikan pengguna sudah login dan role-nya adalah admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM formulir ORDER BY created_at DESC");

// Fungsi untuk membuat link preview file
function createPreviewLink($filePath, $linkText) {
    if (empty($filePath)) {
        return "Tidak Ada File";
    }
    // Asumsi file disimpan di folder 'uploads' dan 'uploads/surat_persetujuan'
    $fullPath = basename($filePath);
    return "<a href='uploads/$fullPath' target='_blank'>$linkText</a>";
}

// Fungsi untuk membuat link download formulir
function createDownloadLink($id) {
    return "<a href='generate_form.php?id=$id'>Download</a>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - Data Pendaftar</title>
    <link rel="stylesheet" href="block/tampil_dataAdmin.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="sidebar">
    <h2>E-Berlian</h2>
    <ul>
        <li><a href="tampil_dataAdmin.php">Pendaftar</a></li>
        <li><a href="file.php">File Verifikasi</a></li>
        <li><a href="user.php">User</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h2>Dashboard (Admin)</h2>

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
                    // --- Mendefinisikan variabel-variabel yang dibutuhkan ---

                    // Mendefinisikan status dan kelas CSS-nya
                    $status = htmlspecialchars($row['status'] ?? 'Pending');
                    $statusClass = '';
                    switch ($status) {
                        case 'Disetujui':
                            $statusClass = 'status-success';
                            break;
                        case 'Ditolak':
                            $statusClass = 'status-danger';
                            break;
                        default:
                            $statusClass = 'status-warning';
                            break;
                    }

                    // Mendefinisikan link preview file
                    $previewFoto = createPreviewLink($row['foto'] ?? '', 'Lihat Foto');
                    $previewIdentitas = createPreviewLink($row['identitas'] ?? '', 'Lihat Identitas');
                    $previewSuratPermohonan = createPreviewLink($row['surat_permohonan'] ?? '', 'Lihat Surat');
                    $previewSuratIzin = createPreviewLink($row['surat_izin'] ?? '', 'Lihat Surat');
                    $previewDokumen = createPreviewLink($row['dokumen'] ?? '', 'Lihat Berkas');
                    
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
                    <td><?= $previewDokumen ?></td>
                    <td><?= $downloadFormulir ?></td>
                    <td>
                        <a class="btn-edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a><br>
                        <a class="btn-delete" href="proses.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>