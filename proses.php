<?php
session_start();
include 'db.php';
require 'vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

// Pengecekan keamanan: Aksi 'login' sudah tidak ada di sini.
// Semua aksi yang tersisa memerlukan session.
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Anda harus login untuk melakukan aksi ini.";
    header("Location: login.php");
    exit;
}

// -------------------- POST ACTION --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    switch ($_POST['aksi']) {

        // -------------------- TAMBAH USER --------------------
        case 'tambah_user':
            // Pengecekan role admin
            if ($_SESSION['role'] !== 'admin') {
                $_SESSION['error'] = "Anda tidak memiliki hak akses untuk menambah user.";
                header("Location: user.php");
                exit;
            }
            
            $username = htmlspecialchars($_POST['username']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Menggunakan password_hash() yang benar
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
            // Pengecekan role admin
            if ($_SESSION['role'] !== 'admin') {
                $_SESSION['error'] = "Anda tidak memiliki hak akses untuk mengedit user.";
                header("Location: user.php");
                exit;
            }
            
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
            $user_id = $_SESSION['user_id'];
            
            $nama             = htmlspecialchars($_POST['nama'] ?? '');
            $nim              = htmlspecialchars($_POST['nim'] ?? '');
            $email            = htmlspecialchars($_POST['email'] ?? '');
            $asaluniv         = htmlspecialchars($_POST['asaluniv'] ?? '');
            $alamat           = htmlspecialchars($_POST['alamat'] ?? '');
            $tujuanpenelitian = htmlspecialchars($_POST['tujuanpenelitian'] ?? '');
            $nomorhp          = htmlspecialchars($_POST['nomorhp'] ?? '');
            $created_at       = date("Y-m-d H:i:s");

            $permohonan_array = $_POST['permohonan'] ?? [];
            $permohonan_lain  = isset($_POST['permohonan_lain']) ? htmlspecialchars($_POST['permohonan_lain']) : '';

            if (is_array($permohonan_array) && in_array('Yang lain', $permohonan_array) && !empty($permohonan_lain)) {
                $key = array_search('Yang lain', $permohonan_array);
                if ($key !== false) {
                    $permohonan_array[$key] = 'Yang lain: ' . $permohonan_lain;
                }
            }
            $permohonan = implode(', ', $permohonan_array);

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
                (nama, nim, email, asaluniv, alamat, tujuanpenelitian, permohonan, permohonan_lain, nomorhp, foto, identitas, surat_permohonan, surat_izin, dokumen, created_at, user_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $query);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssssssssssssi", 
                    $nama, $nim, $email, $asaluniv, $alamat, $tujuanpenelitian, 
                    $permohonan, $permohonan_lain, $nomorhp, 
                    $foto, $identitas, $surat_permohonan, $surat_izin, $dokumen, 
                    $created_at, $user_id
                );
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            $_SESSION['popup_message'] = "Data formulir berhasil disimpan!";
            $_SESSION['popup_status'] = "success";
            header("Location: tampil_data.php");
            exit;

        // -------------------- EDIT FORMULIR --------------------
        case 'edit':
            // Pengecekan role admin
            if ($_SESSION['role'] !== 'admin') {
                $_SESSION['error'] = "Anda tidak memiliki hak akses untuk mengedit formulir.";
                header("Location: tampil_data.php");
                exit;
            }
            
            $id               = $_POST['id'];
            $nama             = htmlspecialchars($_POST['nama'] ?? '');
            $nim              = htmlspecialchars($_POST['nim'] ?? '');
            $email            = htmlspecialchars($_POST['email'] ?? '');
            $asaluniv         = htmlspecialchars($_POST['asaluniv'] ?? '');
            $alamat           = htmlspecialchars($_POST['alamat'] ?? '');
            $tujuanpenelitian = htmlspecialchars($_POST['tujuanpenelitian'] ?? '');
            $permohonan       = htmlspecialchars($_POST['permohonan'] ?? '');
            $permohonan_lain  = htmlspecialchars($_POST['permohonan_lain'] ?? '');
            $nomorhp          = htmlspecialchars($_POST['nomorhp'] ?? '');

            $query = "UPDATE formulir 
                SET nama=?, nim=?, email=?, asaluniv=?, alamat=?, tujuanpenelitian=?, permohonan=?, permohonan_lain=?, nomorhp=? 
                WHERE id=?";
            $stmt = mysqli_prepare($conn, $query);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssssssi", 
                    $nama, $nim, $email, $asaluniv, $alamat, 
                    $tujuanpenelitian, $permohonan, $permohonan_lain, $nomorhp, $id
                );
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            $_SESSION['popup_message'] = "Data berhasil diperbarui!";
            $_SESSION['popup_status'] = "success";
            header("Location: tampil_dataAdmin.php");
            exit;
    }
}

// -------------------- HAPUS USER --------------------
if (isset($_GET['hapus_user'])) {
    // Pengecekan role admin
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        $_SESSION['error'] = "Anda tidak memiliki hak akses untuk menghapus user.";
        header("Location: login.php");
        exit;
    }
    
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
    // Pengecekan role admin
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        $_SESSION['error'] = "Anda tidak memiliki hak akses untuk menghapus data pendaftar.";
        header("Location: login.php");
        exit;
    }

    $id = intval($_GET['hapus']);
    $stmt = $conn->prepare("DELETE FROM formulir WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    $_SESSION['popup_message'] = "Data pendaftar berhasil dihapus!";
    $_SESSION['popup_status'] = "success";
    header("Location: tampil_dataAdmin.php");
    exit;
}

// =================== HAPUS SURAT PERSETUJUAN (ADMIN) ===================
if (isset($_GET['hapus_persetujuan']) && isset($_GET['file'])) {
    // Pengecekan role admin
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        $_SESSION['error'] = "Anda tidak memiliki hak akses untuk menghapus surat persetujuan.";
        header("Location: login.php");
        exit;
    }
    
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
?>