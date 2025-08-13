<?php
session_start();
include 'db.php';

$uploadStatus = "";
$uploadMessage = "";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    $uploadStatus = "error";
    $uploadMessage = "Akses tidak diizinkan.";
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $file = $_FILES['surat_persetujuan'];

    if (!is_numeric($id) || $id <= 0) {
        $uploadStatus = "error";
        $uploadMessage = "ID pengajuan tidak valid.";
    } else if ($file['error'] === 0) {
        $uploadDir = 'uploads/surat_persetujuan/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFileName = time() . '_' . uniqid() . '.' . $fileExtension;
        $targetPath = $uploadDir . $newFileName;

        // Cek apakah ada file lama dan hapus
        $selectStmt = $conn->prepare("SELECT surat_persetujuan FROM formulir WHERE id = ?");
        $selectStmt->bind_param("i", $id);
        $selectStmt->execute();
        $selectStmt->bind_result($oldFileName);
        $selectStmt->fetch();
        $selectStmt->close();

        if (!empty($oldFileName) && file_exists($uploadDir . $oldFileName)) {
            unlink($uploadDir . $oldFileName);
        }

        // Upload file baru
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Simpan ke database + tanggal upload
            $updateStmt = $conn->prepare("UPDATE formulir SET status = 'Disetujui', surat_persetujuan = ?, tanggal_upload = NOW() WHERE id = ?");
            $updateStmt->bind_param("si", $newFileName, $id);

            if ($updateStmt->execute()) {
                $uploadStatus = "success";
                $uploadMessage = "Pengajuan berhasil disetujui dan surat persetujuan berhasil diupload.";
            } else {
                $uploadStatus = "error";
                $uploadMessage = "Gagal menyimpan data ke database.";
            }
            $updateStmt->close();
        } else {
            $uploadStatus = "error";
            $uploadMessage = "Gagal mengupload file ke server.";
        }
    } else {
        $uploadStatus = "error";
        $uploadMessage = "Terjadi kesalahan saat mengupload file.";
    }
} else {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        header('Location: file.php');
        exit;
    }
    $submission_id = $_GET['id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Setujui Pengajuan</title>
    <link rel="stylesheet" href="block/tampil_dataAdmin.css">
</head>
<body>
    <div class="main-content">
        <h3>Upload Surat Persetujuan untuk Pengajuan #<?= htmlspecialchars($submission_id) ?></h3>
        <form action="upload_persetujuan.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= htmlspecialchars($submission_id) ?>">
            <label for="surat_persetujuan">Pilih File (PDF/DOCX):</label><br>
            <input type="file" name="surat_persetujuan" id="surat_persetujuan" required><br><br>
            <button type="submit" name="submit_upload" class="btn-approve">Unggah dan Setujui</button>
            <a href="file.php" class="btn-cancel">Batal</a>
        </form>
    </div>
</body>
</html>
<?php
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi Upload</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        Swal.fire({
            icon: '<?= $uploadStatus ?>',
            title: '<?= $uploadStatus === "success" ? "Berhasil!" : "Gagal!" ?>',
            text: '<?= $uploadMessage ?>',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'file.php';
        });
    </script>
</body>
</html>
