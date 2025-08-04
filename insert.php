<?php
include('config/db/database.php');

$username = 'dokter';
$password = password_hash('dokter123', PASSWORD_DEFAULT); // Hash password dengan bcrypt
$role = 'dokter';

$query = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("sss", $username, $password, $role);
$stmt->execute();

echo "User berhasil ditambahkan!";
?>
