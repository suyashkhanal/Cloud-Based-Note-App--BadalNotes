<?php
$conn = new mysqli("localhost", "root", "", "badalnotes2");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>