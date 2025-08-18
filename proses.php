<?php
session_start();
include 'db.php';
require 'vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

// Fungsi untuk menentukan URL pengalihan
function getRedirectUrl($defaultUrl) {
    if (isset($_POST['redirect_to']) && !empty($_POST['redirect_to'])) {
        $redirect_url = filter_var($_POST['redirect_to'], FILTER_SANITIZE_URL);
        // Tambahan keamanan: pastikan URL mengarah ke halaman yang valid
        if (strpos($redirect_url, 'tampil_data.php') !== false || strpos($redirect_url, 'tampil_dataAdmin.php') !== false) {
            return $redirect_url;
        }
    }
    return $defaultUrl;
}

// -------------------- POST ACTION --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    switch ($_POST['aksi']) {

        // -------------------- TAMBAH USER --------------------
        case 'tambah_user':
            $username = htmlspecialchars($_POST['username']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role     = $_POST['role'];

            $query = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $query);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sss", $username, $password, $role);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            $_SESSION['popup_message'] = "User berhasil ditambahkan!";
            $_SESSION['popup_status'] = "success";
            header("Location: user.php");
            exit;

        // -------------------- EDIT USER --------------------
        case 'edit_user':
            $id       = $_POST['id'];
            $username = htmlspecialchars($_POST['username']);
            $role     = $_POST['role'];
            $password = $_POST['password'];

            if (!empty($password)) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $query = "UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?";
                $stmt = mysqli_prepare($conn, $query);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sssi", $username, $hashed, $role, $id);
                }
            } else {
                $query = "UPDATE users SET username = ?, role = ? WHERE id = ?";
                $stmt = mysqli_prepare($conn, $query);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssi", $username, $role, $id);
                }
            }
            if ($stmt) {
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            $_SESSION['popup_message'] = "User berhasil diubah!";
            $_SESSION['popup_status'] = "success";
            header("Location: user.php");
            exit;

        // -------------------- TAMBAH FORMULIR --------------------
        case 'tambah':
            $nama             = htmlspecialchars($_POST['nama'] ?? '');
            $nim              = htmlspecialchars($_POST['nim'] ?? '');
            $email            = htmlspecialchars($_POST['email'] ?? '');
            $alamat           = htmlspecialchars($_POST['alamat'] ?? '');
            $tujuanpenelitian = htmlspecialchars($_POST['tujuanpenelitian'] ?? '');
            $nomorhp          = htmlspecialchars($_POST['nomorhp'] ?? '');

            $permohonan_array = $_POST['permohonan'] ?? [];
            $permohonan_lain  = htmlspecialchars($_POST['permohonan_lain'] ?? '');

            if (in_array('Yang lain', $permohonan_array) && !empty($permohonan_lain)) {
                $permohonan_array = array_diff($permohonan_array, ['Yang lain']);
                $permohonan_array[] = "Yang lain: " . $permohonan_lain;
            }
            $permohonan_data = implode(', ', $permohonan_array);

            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            function uploadFile($field, $uploadDir, $allowedExtensions = null) {
                if (isset($_FILES[$field]) && $_FILES[$field]['error'] == 0) {
                    $fileName = $_FILES[$field]['name'];
                    $tmpName  = $_FILES[$field]['tmp_name'];
                    $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    
                    if ($allowedExtensions && !in_array($ext, $allowedExtensions)) {
                        return null;
                    }
                    
                    $newName  = $uploadDir . uniqid($field . '_', true) . '.' . $ext;
                    if (move_uploaded_file($tmpName, $newName)) {
                        return $newName;
                    }
                }
                return null;
            }

            $foto             = uploadFile('foto', $uploadDir, ['jpg', 'jpeg', 'png']);
            $identitas        = uploadFile('identitas', $uploadDir, ['jpg', 'jpeg', 'png']); 
            $surat_permohonan = uploadFile('surat_permohonan', $uploadDir, ['jpg', 'jpeg', 'png','pdf', 'doc', 'docx']);
            $surat_izin       = uploadFile('surat_izin', $uploadDir, ['jpg', 'jpeg', 'png','pdf', 'doc', 'docx']);
            $dokumen          = uploadFile('dokumen', $uploadDir, ['pdf', 'doc', 'docx', 'xls', 'xlsx']);

            if ($identitas === null) {
                $_SESSION['error'] = "Gagal mengunggah file identitas. Pastikan file berformat JPG/JPEG/PNG.";
                header("Location: tampil_data.php");
                exit;
            }

            $query = "INSERT INTO formulir 
                (nama, nim, email, alamat, tujuanpenelitian, nomorhp, permohonan_data, foto, identitas, surat_permohonan, surat_izin, dokumen, status, tgl_pengajuan, tgl_update) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Menunggu', NOW(), NOW())";

            $stmt = mysqli_prepare($conn, $query);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssssssssss", 
                    $nama, $nim, $email, $alamat, $tujuanpenelitian, $nomorhp, $permohonan_data,
                    $foto, $identitas, $surat_permohonan, $surat_izin, $dokumen
                );
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            $_SESSION['popup_message'] = "Data formulir berhasil disimpan!";
            $_SESSION['popup_status'] = "success";
            header("Location: tampil_data.php");
            exit;
            
        // -------------------- EDIT FORMULIR (PERBAIKAN) --------------------
        case 'edit':
            $id               = $_POST['id'];
            $nama             = htmlspecialchars($_POST['nama'] ?? '');
            $nim              = htmlspecialchars($_POST['nim'] ?? '');
            $email            = htmlspecialchars($_POST['email'] ?? '');
            $alamat           = htmlspecialchars($_POST['alamat'] ?? '');
            $tujuanpenelitian = htmlspecialchars($_POST['tujuanpenelitian'] ?? '');
            $nomorhp          = htmlspecialchars($_POST['nomorhp'] ?? '');

            $permohonan_array = $_POST['permohonan_data'] ?? [];
            $permohonan_lain  = htmlspecialchars($_POST['permohonan_lain'] ?? '');

            if (in_array('Yang lain', $permohonan_array) && !empty($permohonan_lain)) {
                $permohonan_array = array_diff($permohonan_array, ['Yang lain']);
                $permohonan_array[] = "Yang lain: " . $permohonan_lain;
            }
            $permohonan_data = implode(', ', $permohonan_array);

            $query = "UPDATE formulir 
                SET nama=?, nim=?, email=?, alamat=?, tujuanpenelitian=?, permohonan_data=?, nomorhp=?, tgl_update=NOW() 
                WHERE id=?";
            $stmt = mysqli_prepare($conn, $query);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssssi", 
                    $nama, $nim, $email, $alamat, 
                    $tujuanpenelitian, $permohonan_data, $nomorhp, $id
                );
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            $_SESSION['popup_message'] = "Data berhasil diperbarui!";
            $_SESSION['popup_status'] = "success";

            // Mengalihkan kembali ke halaman asal
            header("Location: " . getRedirectUrl('tampil_dataAdmin.php'));
            exit;
    }
}

// -------------------- HAPUS USER --------------------
if (isset($_GET['hapus_user'])) {
    $id = intval($_GET['hapus_user']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    $_SESSION['popup_message'] = "User berhasil dihapus!";
    $_SESSION['popup_status'] = "success";
    header("Location: user.php");
    exit;
}

// -------------------- HAPUS DATA PENDAFTAR --------------------
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    
    // Ambil URL pengalihan dari GET, atau gunakan default
    $redirect_url = 'tampil_dataAdmin.php';
    if (isset($_GET['redirect_to']) && !empty($_GET['redirect_to'])) {
        $redirect_url = filter_var($_GET['redirect_to'], FILTER_SANITIZE_URL);
    }

    $stmt = $conn->prepare("DELETE FROM formulir WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    $_SESSION['popup_message'] = "Data pendaftar berhasil dihapus!";
    $_SESSION['popup_status'] = "success";

    // Mengalihkan kembali ke halaman asal
    header("Location: " . $redirect_url);
    exit;
}

// -------------------- HAPUS SURAT PERSETUJUAN (ADMIN) --------------------
if (isset($_GET['hapus_persetujuan']) && isset($_GET['file'])) {
    $id = intval($_GET['hapus_persetujuan']);
    $fileName = basename($_GET['file']); 

    $filePath = "uploads/surat_persetujuan/" . $fileName; 
    
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    $update = $conn->prepare("UPDATE formulir SET surat_persetujuan = NULL WHERE id = ?");
    $update->bind_param("i", $id);
    $update->execute();
    $update->close();

    $_SESSION['popup_message'] = "Surat persetujuan berhasil dihapus.";
    $_SESSION['popup_status'] = "success";
    header("Location: file.php");
    exit;
}