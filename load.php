<?php
include "db.php";

$result = $conn->query("SELECT id, title FROM notes");

$notes = [];

while($row = $result->fetch_assoc()) {
    $notes[] = $row;
}

echo json_encode($notes);
?>