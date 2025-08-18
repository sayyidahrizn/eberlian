<?php
session_start();
include 'db.php';

// Pastikan parameter 'id' ada dan merupakan angka
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Siapkan query untuk memperbarui status
    $query = "UPDATE formulir SET status_proses = 'selesai' WHERE id = ?";
    
    // Menggunakan prepared statement untuk mencegah SQL injection
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        // Berhasil, arahkan kembali ke halaman tampil data
        header("Location: tampil_data.php?status=success");
        exit();
    } else {
        // Gagal, tampilkan pesan error
        die("Gagal mengakhiri proses: " . mysqli_error($conn));
    }
} else {
    // Parameter 'id' tidak valid, arahkan kembali
    header("Location: tampil_data.php?status=error");
    exit();
}

mysqli_close($conn);
?>