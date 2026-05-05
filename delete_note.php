<?php
session_start();
include "db.php";

$id = $_POST['id'];
$user_id = $_SESSION['user_id'];

$conn->query("DELETE FROM notes WHERE id='$id' AND user_id='$user_id'");

echo "deleted";
?>