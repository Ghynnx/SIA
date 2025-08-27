<?php
$host = 'localhost';
$dbname = 'attendance_db';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die('Database connection failed');
}

$user = 'admin';
$pass = 'testadmin123';
$hash = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO accounts (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $user, $hash);

if ($stmt->execute()) {
    echo "Admin account created!";
} else {
    echo "Failed to create account (maybe it already exists).";
}
$stmt->close();
$conn->close();
?>