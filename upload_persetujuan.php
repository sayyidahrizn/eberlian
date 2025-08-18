<?php
session_start();
include 'db.php'; // Pastikan file ini berisi koneksi ke database Anda

// Variabel untuk status dan pesan
$uploadStatus = "error";
$uploadMessage = "Terjadi kesalahan saat memproses permintaan.";

// Logika utama hanya berjalan jika ada data POST yang dikirimkan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $file = $_FILES['surat_persetujuan'];

    // Validasi ID pengajuan
    if (!is_numeric($id) || $id <= 0) {
        $uploadMessage = "ID pengajuan tidak valid.";
    } 
    // Validasi unggahan file
    else if ($file['error'] === 0) {
        $uploadDir = 'uploads/surat_persetujuan/';
        
        // Buat direktori jika belum ada
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Ambil ekstensi file dan buat nama unik
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFileName = time() . '_' . uniqid() . '.' . $fileExtension;
        $targetPath = $uploadDir . $newFileName;

        // Cek file lama di database dan hapus
        $selectStmt = $conn->prepare("SELECT surat_persetujuan FROM formulir WHERE id = ?");
        $selectStmt->bind_param("i", $id);
        $selectStmt->execute();
        $selectStmt->bind_result($oldFileName);
        $selectStmt->fetch();
        $selectStmt->close();

        if (!empty($oldFileName) && file_exists($uploadDir . $oldFileName)) {
            unlink($uploadDir . $oldFileName);
        }

        // Unggah file baru ke server
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Update status dan nama file di database
            $updateStmt = $conn->prepare("UPDATE formulir SET status = 'Disetujui', surat_persetujuan = ?, tanggal_upload = NOW() WHERE id = ?");
            $updateStmt->bind_param("si", $newFileName, $id);

            if ($updateStmt->execute()) {
                $uploadStatus = "success";
                $uploadMessage = "Pengajuan berhasil disetujui dan surat persetujuan berhasil diunggah.";
            } else {
                $uploadMessage = "Gagal menyimpan data ke database. Silakan coba lagi.";
            }
            $updateStmt->close();
        } else {
            $uploadMessage = "Gagal mengunggah file ke server.";
        }
    } else {
        $uploadMessage = "Terjadi kesalahan saat mengunggah file. Kode error: " . $file['error'];
    }
} else {
    $uploadMessage = "Akses tidak valid atau data tidak lengkap.";
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi Unggah</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        // Tampilkan notifikasi SweetAlert
        Swal.fire({
            icon: '<?= $uploadStatus ?>',
            title: '<?= $uploadStatus === "success" ? "Berhasil!" : "Gagal!" ?>',
            text: '<?= $uploadMessage ?>',
            confirmButtonText: 'OK'
        }).then(() => {
            // Setelah pengguna menekan OK, arahkan ke halaman 'file.php'
            window.location.href = 'file.php';
        });
    </script>
</body>
</html>