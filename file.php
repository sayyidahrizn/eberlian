<?php
session_start();
include 'db.php';

// === Cek apakah user sudah login dan role-nya admin ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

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
$query = "SELECT * FROM formulir $search_sql ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

// Ambil pesan pop-up dari session
$popup_message = '';
$popup_status = '';
if (isset($_SESSION['popup_message'])) {
    $popup_message = $_SESSION['popup_message'];
    $popup_status = $_SESSION['popup_status'];
    unset($_SESSION['popup_message']);
    unset($_SESSION['popup_status']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - File Verifikasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="block/file_verif.css">
    <style>
        .hidden-input-file {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
        .custom-file-button {
            background-color: #007bff;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            display: inline-block;
            transition: background-color 0.2s;
        }
        .custom-file-button:hover {
            background-color: #0056b3;
        }
        .filename-display {
            margin-top: 5px;
            font-size: 12px;
            color: #555;
        }
        .pagination a {
            margin: 0 3px;
            padding: 4px 8px;
            text-decoration: none;
            border: 1px solid #ccc;
        }
        .pagination a.active {
            background-color: #007bff;
            color: white;
        }
        .pagination a.disabled {
            pointer-events: none;
            color: #ccc;
        }
        .top-controls {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="popup-overlay" id="success-popup">
    <div class="popup-box">
        <div class="popup-icon" id="popup-icon">
            <i class="fas fa-check"></i>
        </div>
        <h3>Berhasil!</h3>
        <p id="popup-text"></p>
        <button class="popup-button" onclick="hidePopup()">OK</button>
    </div>
</div>

<div class="sidebar">
    <h2>E-Berlian</h2>
    <ul>
        <li><a href="tampil_dataAdmin.php">Pendaftar</a></li>
        <li><a href="file.php" class="active">File Verifikasi</a></li>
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
    <h2>File Verifikasi</h2>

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
            <span>Total Data: <?= $total_data ?></span>
        </div>
    </div>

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
                <th>Tanggal Upload</th>
                <th>Surat Persetujuan</th>
                <th class="centered">AKSI</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = $offset + 1; while($row = mysqli_fetch_assoc($result)): ?>
            <?php
                $id = $row['id'];
                $suratPersetujuanPath = $row['surat_persetujuan'] ?? '';
                $linkSurat = "<span>-</span>";
                if (!empty($suratPersetujuanPath)) {
                    $suratUrlPath = 'uploads/surat_persetujuan/' . htmlspecialchars($suratPersetujuanPath);
                    $fullSuratPath = __DIR__ . '/uploads/surat_persetujuan/' . $suratPersetujuanPath;
                    if (file_exists($fullSuratPath)) {
                        $linkSurat = "<a href='" . $suratUrlPath . "' target='_blank'>" . htmlspecialchars(basename($suratPersetujuanPath)) . "</a>";
                    }
                }
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= !empty($row['tgl_pengajuan']) ? date('d-m-Y H:i', strtotime($row['tgl_pengajuan'])) : '-' ?></td>
                <td><?= htmlspecialchars($row['nama'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['nim'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td>
                <td><?= nl2br(htmlspecialchars($row['tujuanpenelitian'] ?? '')) ?></td>
                <td><?= nl2br(htmlspecialchars($row['permohonan_data'] ?? '')) ?></td>
                <td><?= nl2br(htmlspecialchars($row['status'] ?? '')) ?></td>
                <td>
                    <?= !empty($row['tanggal_upload']) ? date('d-m-Y H:i', strtotime($row['tanggal_upload'])) : '-' ?>
                </td>
                <td>
                    <form id="form-upload-<?= $id ?>" action="upload_persetujuan.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="file" name="surat_persetujuan" id="surat_persetujuan_<?= $id ?>" class="hidden-input-file">
                        <label for="surat_persetujuan_<?= $id ?>" class="custom-file-button">Choose File</label>
                        <br><?= $linkSurat ?>
                    </form>
                </td>
                <td class="centered">
                    <button type="submit" form="form-upload-<?= $id ?>" class="btn-detail" style="background-color: #28a745;">
                        <i class="fas fa-upload"></i> Unggah
                    </button>
                    <?php if (!empty($suratPersetujuanPath)): ?>
                    <a href="proses.php?hapus_persetujuan=<?= $id ?>&file=<?= htmlspecialchars(basename($suratPersetujuanPath)) ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus surat persetujuan ini?')">
                        <i class="fas fa-trash-alt"></i> Hapus
                    </a>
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
</div>

<script>
    function showPopup(message, status) {
        document.getElementById('popup-text').innerText = message;
        const popupIcon = document.getElementById('popup-icon');
        if (status === 'success') {
            popupIcon.innerHTML = '<i class="fas fa-check"></i>';
            popupIcon.classList.remove('fail');
        } else {
            popupIcon.innerHTML = '<i class="fas fa-times"></i>';
            popupIcon.classList.add('fail');
        }
        document.getElementById('success-popup').style.display = 'flex';
    }
    function hidePopup() {
        document.getElementById('success-popup').style.display = 'none';
    }
    const popupMessage = "<?= $popup_message ?>";
    const popupStatus = "<?= $popup_status ?>";
    if (popupMessage !== '') {
        showPopup(popupMessage, popupStatus);
    }
</script>

</body>
</html>
