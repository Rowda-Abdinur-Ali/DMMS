<?php
include 'dbconnect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['admin_id'])) {
    header('Location: sign-in-cover.php');
    exit();
}

$password = trim($_POST['password']);
$confirm = trim($_POST['confirm_password']);

if (empty($password) || empty($confirm)) {
    die('Please fill in both password fields.');
}

if ($password !== $confirm) {
    die('Passwords do not match.');
}

$hashed = password_hash($password, PASSWORD_BCRYPT);
$admin_id = (int) $_SESSION['admin_id'];

$stmt = $conn->prepare("UPDATE Admin SET password = ? WHERE id = ?");
$stmt->bind_param("si", $hashed, $admin_id);

if ($stmt->execute()) {
    $stmt->close();
    session_unset();
    session_destroy();
    header("Location: sign-in-cover.php?reset=success");
    exit();
} else {
    echo "Error updating password: " . $conn->error;
}
?>
