<?php
include "db.php";

if(isset($_POST['title'])) {
    $title = $_POST['title'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO notes (title, content, password_hash)
                  VALUES ('$title', '', '$password')");
}

if(isset($_POST['id']) && isset($_POST['content'])) {
    $id = $_POST['id'];
    $content = $_POST['content'];

    $conn->query("UPDATE notes SET content='$content' WHERE id=$id");
}
?>