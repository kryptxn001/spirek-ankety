<?php
session_start();

include 'backend.php';
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("UPDATE users SET session_token = NULL WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
}

session_unset();
session_destroy();
header("Location: index.php");
exit;
?>