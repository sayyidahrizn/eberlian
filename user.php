<?php
session_start();
include 'db.php';

// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah role = admin
if ($_SESSION['role'] !== 'admin') {
    // Kalau bukan admin, tendang ke halaman user biasa
    header("Location: index.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - Data User</title>
    <link rel="stylesheet" href="block/tampil_User.css">
</head>
<body>

<div class="sidebar">
    <h2>E-Berlian</h2>
    <ul>
        <li><a href="tampil_dataAdmin.php">Pendaftar</a></li>
        <li><a href="tampil_dataAdmin.php">File Verifikasi</a></li>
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

<div class="content">
    <h2>Data User</h2>

    <button class="btn-tambah" onclick="document.getElementById('popupForm').style.display='block'">+ Tambah User</button>

    <table>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['role']) ?></td>
                <td>
                    <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                    <a href="proses.php?hapus_user=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<!-- POPUP FORM TAMBAH USER -->
<div class="popup" id="popupForm">
    <div class="popup-content">
        <span class="close" onclick="document.getElementById('popupForm').style.display='none'">&times;</span>
        <h3>Tambah User Baru</h3>
        <form method="POST" action="proses.php">
            <input type="hidden" name="aksi" value="tambah_user">
            <label>Username:</label>
            <input type="text" name="username" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role">
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>

            <button type="submit" class="submit-btn">Simpan</button>
        </form>
    </div>
</div>

</body>
</html>
