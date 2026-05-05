<?php
session_start();
include "db.php";

$id = $_POST['id'];
$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM notes WHERE id='$id' AND user_id='$user_id'");
$row = $result->fetch_assoc();

echo json_encode($row);
?>