<?php
include 'db.php';

// Data user baru
$username = "sayyidah";
$password = "sayyidah123";
$role     = "admin";

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Hapus user lama dengan username yang sama (opsional, biar tidak dobel)
$conn->query("DELETE FROM users WHERE username='$username'");

// Simpan ke database
$stmt = $conn->prepare("INSERT INTO users (username, password, role, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("sss", $username, $hashedPassword, $role);

if ($stmt->execute()) {
    echo "✅ User '$username' berhasil ditambahkan!<br>";
    echo "🔑 Password asli: $password<br>";
    echo "🔒 Password hash: $hashedPassword<br>";
    echo "<br>Coba login sekarang dengan username <b>$username</b> dan password <b>$password</b>";
} else {
    echo "❌ Error: " . $stmt->error;
}
