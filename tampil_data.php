<?php
session_start();
include 'db.php';

// === Pagination ===
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// === Pencarian ===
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

// Hitung total data
$total_query = "SELECT COUNT(*) as total FROM formulir $search_sql";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data dengan pagination dan urutkan berdasarkan tanggal pengajuan terbaru
$query = "SELECT * FROM formulir $search_sql ORDER BY tgl_pengajuan DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

// Fungsi untuk membuat link preview file
function createPreviewLink($filePath, $linkText) {
    if (empty($filePath)) return "Tidak Ada File";
    if (!file_exists($filePath) && !file_exists("uploads/" . basename($filePath))) return "Tidak Ada File";
    $fullPath = basename($filePath);
    return "<a href='uploads/$fullPath' target='_blank'>$linkText</a>";
}

// Fungsi untuk membuat link download formulir
function createDownloadLink($id) {
    return "<a href='download_formulir.php?id=$id'>Download</a>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pendaftaran</title>
    <link rel="stylesheet" href="block/tampil_data.css">
    <style>
        .btn-disabled {
            background-color: #cccccc;
            color: #666666;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>
<body>

<div class="main-content">
    <h2>Riwayat Pendaftaran</h2>

    <div class="top-controls">
        <form method="GET">
            <input type="text" name="search" placeholder="Cari data..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Cari</button>
        </form>

        <div class="pagination">
            <a href="?page=1&search=<?= urlencode($search) ?>" class="<?= ($page == 1) ? 'disabled' : '' ?>">|&lt;</a>
            <a href="?page=<?= max(1, $page - 1) ?>&search=<?= urlencode($search) ?>" class="<?= ($page == 1) ? 'disabled' : '' ?>">&lt;</a>
            <a href="?page=<?= min($total_pages, $page + 1) ?>&search=<?= urlencode($search) ?>" class="<?= ($page == $total_pages) ? 'disabled' : '' ?>">&gt;</a>
            <a href="?page=<?= $total_pages ?>&search=<?= urlencode($search) ?>" class="<?= ($page == $total_pages) ? 'disabled' : '' ?>">&gt;|</a>
            <span class="total-data">Total Data: <?= $total_data ?></span>
        </div>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th class="tanggal">Tanggal Daftar</th>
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
                <?php $no = $offset + 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <?php
                        $previewFoto = createPreviewLink($row['foto'] ?? '', 'Lihat Foto');
                        $previewIdentitas = createPreviewLink($row['identitas'] ?? '', 'Lihat Identitas');
                        $previewSuratPermohonan = createPreviewLink($row['surat_permohonan'] ?? '', 'Lihat Surat');
                        $previewSuratIzin = createPreviewLink($row['surat_izin'] ?? '', 'Lihat Surat');
                        $previewBerkasLainnya = createPreviewLink($row['dokumen'] ?? '', 'Lihat Berkas');
                        $downloadFormulir = createDownloadLink($row['id']);
                        $is_selesai = ($row['status_proses'] === 'selesai');
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="tanggal">
                            <?php 
                            if (!empty($row['tgl_pengajuan'])) {
                                echo date('d-m-Y H:i', strtotime($row['tgl_pengajuan']));
                            } else {
                                echo "-";
                            }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['nama'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['nim'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td>
                        <td><?= nl2br(htmlspecialchars($row['tujuanpenelitian'] ?? '')) ?></td>
                        <td>
                            <?php
                                // Menggunakan nama kolom yang benar: 'permohonan_data'
                                $permohonan_data_array = explode(', ', $row['permohonan_data'] ?? '');
                                echo implode('<br>', array_map('htmlspecialchars', $permohonan_data_array));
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
                            <?php if ($is_selesai): ?>
                                <a class="btn-edit btn-disabled" href="#" onclick="return false;">Edit Formulir</a><br>
                                <span class="btn-status">Proses Selesai</span>
                            <?php else: ?>
                                <a class="btn-edit" href="edit.php?id=<?= $row['id'] ?>">Edit Formulir</a><br>
                                <a class="btn-edit" href="akhiri_proses.php?id=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin mengakhiri proses ini? Setelah diakhiri, data tidak bisa diedit lagi.');">Akhiri Proses</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="pagination">
            <?php
            $adjacents = 2;
            $start = max(1, $page - $adjacents);
            $end = min($total_pages, $page + $adjacents);
            ?>

            <a href="?page=1&search=<?= urlencode($search) ?>" class="<?= ($page == 1) ? 'disabled' : '' ?>">|&lt;</a>
            <a href="?page=<?= max(1, $page - 1) ?>&search=<?= urlencode($search) ?>" class="<?= ($page == 1) ? 'disabled' : '' ?>">&lt;</a>

            <?php for ($i = $start; $i <= $end; $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>

            <a href="?page=<?= min($total_pages, $page + 1) ?>&search=<?= urlencode($search) ?>" class="<?= ($page == $total_pages) ? 'disabled' : '' ?>">&gt;</a>
            <a href="?page=<?= $total_pages ?>&search=<?= urlencode($search) ?>" class="<?= ($page == $total_pages) ? 'disabled' : '' ?>">&gt;|</a>
        </div>

    <?php else: ?>
        <p>Belum ada data pendaftaran.</p>
    <?php endif; ?>
</div>

</body>
</html>