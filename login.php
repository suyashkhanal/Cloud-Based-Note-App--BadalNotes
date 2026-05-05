<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE username='$username'");
$user = $result->fetch_assoc();

if($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    echo "success";
    exit;
} else {
    echo "error";
    exit;
}
?>