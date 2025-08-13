<?php
session_start();
include 'db.php';

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: tampil_dataAdmin.php");
    } else {
        header("Location: tampil_data.php");
    }
    exit;
}

$error_message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Jika password hash cocok
        if (password_verify($password, $user['password'])) {
            $login_success = true;
        }
        // Jika password di DB masih plain text dan cocok
        elseif ($password === $user['password']) {
            $login_success = true;

            // Auto update ke hash
            $new_hashed = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update->bind_param("si", $new_hashed, $user['id']);
            $update->execute();
            $update->close();
        }
        else {
            $login_success = false;
        }

        // Jika login sukses
        if ($login_success) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: tampil_dataAdmin.php");
            } else {
                header("Location: tampil_data.php");
            }
            exit();
        } else {
            $error_message = "Username atau password salah.";
        }

    } else {
        $error_message = "Username atau password salah.";
    }
    $query->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="block/login.css">
</head>
<body>
<div class="login-container">
    <h2>Login</h2>
    <?php if (!empty($error_message)): ?>
        <p class="error"><?= htmlspecialchars($error_message) ?></p>
    <?php endif; ?>
    <?php if (isset($_GET['success'])): ?>
        <p class="success"><?= htmlspecialchars($_GET['success']) ?></p>
    <?php endif; ?>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</div>
</body>
</html>
