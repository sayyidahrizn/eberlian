<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo "ID user tidak ditemukan!";
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo "User tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="block/user_Edit.css">
</head>
<body>

<div class="form-wrapper">
    <h2 class="form-title">Edit Data User</h2>
    <form method="POST" action="proses.php">
        <input type="hidden" name="aksi" value="edit_user">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">

        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

        <label>Password (kosongkan jika tidak diubah):</label>
        <input type="password" name="password">

        <label>Role:</label>
        <select name="role">
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
        </select>

        <button type="submit" class="submit-btn">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
