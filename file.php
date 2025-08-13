<?php
session_start();
include 'db.php';

// Mendapatkan jalur absolut ke folder 'uploads'
$upload_dir = realpath(__DIR__ . '/uploads/');

// Pastikan folder 'uploads' ada dan dapat diakses
if (!is_dir($upload_dir)) {
    die("Error: Folder 'uploads' tidak ditemukan. Harap buat folder 'uploads' di direktori yang sama dengan file ini.");
}

// Mengambil semua data dari tabel 'formulir', diurutkan dari yang terbaru
$result = mysqli_query($conn, "SELECT * FROM formulir ORDER BY created_at DESC");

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
        /* CSS tambahan untuk merapikan kolom unggah file */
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
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h2>File Verifikasi</h2>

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
        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
            <?php
                $id = $row['id'];
                
                // Logika untuk menampilkan surat persetujuan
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
                <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
                <td><?= htmlspecialchars($row['nama'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['nim'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td>
                <td><?= nl2br(htmlspecialchars($row['tujuanpenelitian'] ?? '')) ?></td>
                <td><?= nl2br(htmlspecialchars($row['permohonan'] ?? '')) ?></td>
                <td><?= nl2br(htmlspecialchars($row['status'] ?? '')) ?></td>
                <td>
                    <?php 
                    if (!empty($row['tanggal_upload'])) {
                        echo date('d-m-Y H:i', strtotime($row['tanggal_upload']));
                    } else {
                        echo "-";
                    }
                    ?>
                </td>
                <td>
                    <form id="form-upload-<?= $id ?>" action="upload_persetujuan.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        
                        <input type="file" name="surat_persetujuan" id="surat_persetujuan_<?= $id ?>" class="hidden-input-file">
                        
                        <label for="surat_persetujuan_<?= $id ?>" class="custom-file-button">
                            Choose File
                        </label>

                        <br>
                        <?= $linkSurat ?>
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
</div>

<script>
    // Pop-up
    const popupOverlay = document.getElementById('success-popup');
    const popupText = document.getElementById('popup-text');
    const popupIcon = document.getElementById('popup-icon');

    function showPopup(message, status) {
        popupText.innerText = message;
        if (status === 'success') {
            popupIcon.innerHTML = '<i class="fas fa-check"></i>';
            popupIcon.classList.remove('fail');
        } else {
            popupIcon.innerHTML = '<i class="fas fa-times"></i>';
            popupIcon.classList.add('fail');
        }
        popupOverlay.style.display = 'flex';
    }

    function hidePopup() {
        popupOverlay.style.display = 'none';
    }

    const popupMessage = "<?= $popup_message ?>";
    const popupStatus = "<?= $popup_status ?>";

    if (popupMessage !== '') {
        showPopup(popupMessage, popupStatus);
    }
    
    // Tampilkan nama file setelah dipilih
    document.querySelectorAll('.hidden-input-file').forEach(input => {
        input.addEventListener('change', function() {
            const id = this.id.split('_').pop();
            const displayElement = document.getElementById('filename-display-' + id);
            if (this.files.length > 0) {
                displayElement.innerText = this.files[0].name;
            } else {
                displayElement.innerText = 'No file chosen';
            }
        });
    });
</script>

</body>
</html>
