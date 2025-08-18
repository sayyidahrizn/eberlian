<?php
session_start();
include 'db.php';

// Mendapatkan jalur absolut ke folder 'uploads'
$upload_dir = realpath(__DIR__ . '/uploads/');

// Pastikan folder 'uploads' ada
if (!is_dir($upload_dir)) {
    die("Error: Folder 'uploads' tidak ditemukan. Harap buat folder 'uploads' di direktori yang sama dengan file ini.");
}

// === Pagination ===
$limit = 10; // jumlah data per halaman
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

// Ambil data dengan pagination
// Gunakan ORDER BY tgl_pengajuan DESC agar data terbaru muncul di atas
$query = "SELECT * FROM formulir $search_sql ORDER BY tgl_pengajuan DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengumuman</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="block/tampil_data.css">
</head>
<body>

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
        <?php $no = $offset + 1; while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php 
                    // Menggunakan kolom 'tgl_pengajuan' sesuai struktur tabel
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
                <td><?= nl2br(htmlspecialchars($row['permohonan_data'] ?? '')) ?></td>
                <td><?= nl2br(htmlspecialchars($row['status'] ?? '')) ?></td>
                <td class="centered">
                    <?php
                    // Ambil status dan nama file persetujuan
                    $status = $row['status'] ?? '';
                    $suratPersetujuanFileName = $row['surat_persetujuan'] ?? '';
                    
                    // Cek apakah status 'Disetujui' dan ada nama file
                    if ($status === 'Disetujui' && !empty($suratPersetujuanFileName)) {
                        // Tentukan path lengkap ke file
                        $suratUrlPath = 'uploads/surat_persetujuan/' . htmlspecialchars($suratPersetujuanFileName);
                        $fullSuratPath = __DIR__ . '/uploads/surat_persetujuan/' . $suratPersetujuanFileName;

                        // Periksa apakah file benar-benar ada di server
                        if (file_exists($fullSuratPath)) {
                            echo "<a class='btn-download' href='" . $suratUrlPath . "' target='_blank'>Download</a>";
                        } else {
                            echo "<span>File tidak ditemukan</span>";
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
</div>

</body>
</html>