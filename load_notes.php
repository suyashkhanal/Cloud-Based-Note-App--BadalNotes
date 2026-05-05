<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM notes WHERE user_id='$user_id' ORDER BY id DESC");

$notes = [];

while($row = $result->fetch_assoc()) {
    $notes[] = $row;
}

echo json_encode($notes);
?>