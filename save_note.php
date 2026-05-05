<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$title = $_POST['title'];
$content = $_POST['content'];

$conn->query("INSERT INTO notes (user_id, title, content)
              VALUES ('$user_id', '$title', '$content')");
?>