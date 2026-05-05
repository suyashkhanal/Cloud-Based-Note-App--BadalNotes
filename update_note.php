<?php
session_start();
include "db.php";

$id = $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];
$user_id = $_SESSION['user_id'];

$conn->query("UPDATE notes SET title='$title', content='$content' WHERE id='$id' AND user_id='$user_id'");
?>