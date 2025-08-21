<?php
session_start();
include 'db.php';

// ==== CEK LOGIN & ROLE ADMIN ====
if (!isset($_SESSION['user_id'])) {
    // Belum login
    header("Location: login.php");
    exit;
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Pencarian
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_sql = '';
if (!empty($search)) {
    $search_escaped = mysqli_real_escape_string($conn, $search);
    $search_sql = "WHERE nama LIKE '%$search_escaped%' 
                   OR nim LIKE '%$search_escaped%' 
                   OR email LIKE '%$search_escaped%'
                   OR alamat LIKE '%$search_escaped%'
                   OR tujuanpenelitian LIKE '%$search_escaped%'";
}

// Total data
$total_query = "SELECT COUNT(*) as total FROM formulir $search_sql";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data
$query = "SELECT * FROM formulir $search_sql ORDER BY tgl_pengajuan DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
if (!$result) die("Query gagal: " . mysqli_error($conn));

// Fungsi preview file
function createPreviewLink($filePath, $linkText) {
    if (empty($filePath)) return "Tidak Ada File";
    $fullPath = basename($filePath);
    return "<a href='uploads/$fullPath' target='_blank'>$linkText</a>";
}

// Fungsi download formulir
function createDownloadLink($id) {
    return "<a class='btn-download' href='download_formulir.php?id=$id'>Download</a>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - Data Pendaftar</title>
    <link rel="stylesheet" href="block/tampil_dataAdmin.css">
</head>
<body>

<div class="sidebar">
    <h2>E-Berlian</h2>
    <ul>
        <li><a href="tampil_dataAdmin.php">Pendaftar</a></li>
        <li><a href="file.php">File Verifikasi</a></li>
        <li><a href="user.php">User</a></li>
    </ul>

    <!-- Bagian bawah sidebar -->
    <div class="logout-section">
        <?php if (isset($_SESSION['username'])): ?>
            <a href="logout.php" class="logout-link">
                <?= htmlspecialchars($_SESSION['username']) ?> 
                <span class="logout-icon">⏻</span>
            </a>
        <?php else: ?>
            <a href="logout.php" class="logout-link">Logout <span class="logout-icon">⏻</span></a>
        <?php endif; ?>
    </div>
</div>

<div class="main-content">
    <h2>Dashboard Admin</h2>

    <!-- Top Controls -->
    <div class="top-controls">
        <form method="GET">
            <input type="text" name="search" placeholder="Cari data..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Cari</button>
        </form>

        <div class="pagination">
            <a href="?page=1&search=<?= urlencode($search) ?>" class="<?= ($page==1)?'disabled':'' ?>">|&lt;</a>
            <a href="?page=<?= max(1,$page-1) ?>&search=<?= urlencode($search) ?>" class="<?= ($page==1)?'disabled':'' ?>">&lt;</a>
            <a href="?page=<?= min($total_pages,$page+1) ?>&search=<?= urlencode($search) ?>" class="<?= ($page==$total_pages)?'disabled':'' ?>">&gt;</a>
            <a href="?page=<?= $total_pages ?>&search=<?= urlencode($search) ?>" class="<?= ($page==$total_pages)?'disabled':'' ?>">&gt;|</a>
            <span class="total-data">Total Data: <?= $total_data ?></span>
        </div>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th class="centered">No</th>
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
                    <th>Download</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <?php
                        $previewFoto = createPreviewLink($row['foto'] ?? '', 'Lihat Foto');
                        $previewIdentitas = createPreviewLink($row['identitas'] ?? '', 'Lihat Identitas');
                        $previewSuratPermohonan = createPreviewLink($row['surat_permohonan'] ?? '', 'Lihat Surat');
                        $previewSuratIzin = createPreviewLink($row['surat_izin'] ?? '', 'Lihat Surat');
                        $previewDokumen = createPreviewLink($row['dokumen'] ?? '', 'Lihat Berkas');
                        $downloadFormulir = createDownloadLink($row['id']);
                    ?>
                    <tr>
                        <td class="centered"><?= $no++ ?></td>
                        <td><?= !empty($row['tgl_pengajuan']) ? date('d-m-Y H:i', strtotime($row['tgl_pengajuan'])) : '-' ?></td>
                        <td><?= htmlspecialchars($row['nama'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['nim'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td>
                        <td><?= nl2br(htmlspecialchars($row['tujuanpenelitian'] ?? '')) ?></td>
                        <td>
                            <?php
                                $permohonan_data = explode(', ', $row['permohonan_data'] ?? '');
                                echo implode('<br>', array_map('htmlspecialchars', $permohonan_data));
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
    <?php else: ?>
        <p>Belum ada data pendaftaran.</p>
    <?php endif; ?>
</div>

</body>
</html>
