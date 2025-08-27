<?php

$host = 'localhost';
$dbname = 'attendance_db';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

$action = $_POST['action'] ?? '';

if ($action === 'register') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'Student';

    if (!$user || !$pass) {
        echo json_encode(['success' => false, 'message' => 'Username and password required']);
        exit;
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO accounts (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $user, $hash, $role);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Registration successful']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
    }
    $stmt->close();
}
elseif ($action === 'login') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT password, role FROM accounts WHERE username=?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($hash, $role);
        $stmt->fetch();
        if (password_verify($pass, $hash)) {
            echo json_encode(['success' => true, 'role' => $role]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid password']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
    $stmt->close();
}
else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

$conn->close();
?>

<script>
fetch('account.php', {
  method: 'POST',
  headers: {'Content-Type': 'application/x-www-form-urlencoded'},
  body: 'action=login&username=' + encodeURIComponent(username) + '&password=' + encodeURIComponent(password)
})
.then(res => res.json())
.then(data => {
  if (data.success) {
    // Only proceed if login is successful
    // window.location.href = 'dashboard.html'; // or show dashboard
  } else {
    alert(data.message); // Show error and do NOT proceed
  }
});
</script>

<?php
// filepath: c:\Users\Acer\Downloads\SAMS-PE\responsive-qr-attendance\create_admin.php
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
$role = 'Admin';
$hash = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO accounts (username, password, role) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $user, $hash, $role);

if ($stmt->execute()) {
    echo "Admin account created!";
} else {
    echo "Failed to create account (maybe it already exists).";
}
$stmt->close();
$conn->close();
?>