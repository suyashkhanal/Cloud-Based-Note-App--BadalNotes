<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>BadalNotes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app">

    <div class="glass sidebar">
        <h2>☁️ BadalNotes</h2>
        <button class="logout" onclick="logout()">🚪 Logout</button>
        <button class="new-note" onclick="newNote()">➕ New Page</button>
        <div id="noteList" class="note-cards"></div>
    </div>

    <div class="glass main">
        <input id="title" placeholder="Note title">
        <textarea id="content" placeholder="Write your thoughts..."></textarea>
        <div class="editor-buttons">
            <button class="save" onclick="saveNote()">💾 Save</button>
            <button class="delete" onclick="deleteNote()">🗑️ Delete Page</button>
        </div>
    </div>

</div>

<script>
let currentId = null;

function loadNotes() {
    fetch("load_notes.php")
    .then(res => res.json())
    .then(data => {
        let list = document.getElementById("noteList");
        list.innerHTML = "";
        data.forEach(note => {
            let div = document.createElement("div");
            div.className = "note-card";
            div.innerText = note.title || "Untitled";
            div.onclick = () => openNote(note.id);
            list.appendChild(div);
        });
    });
}

function openNote(id) {
    currentId = id;
    fetch("get_note.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `id=${id}`
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("title").value = data.title;
        document.getElementById("content").value = data.content;
    });
}

function newNote() {
    fetch("save_note.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "title=Untitled&content="
    })
    .then(() => fetch("load_notes.php"))
    .then(res => res.json())
    .then(data => {
        loadNotes();
        if(data.length > 0) openNote(data[0].id);
    });
}

function saveNote() {
    let title = encodeURIComponent(document.getElementById("title").value);
    let content = encodeURIComponent(document.getElementById("content").value);

    if(currentId) {
        fetch("update_note.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `id=${currentId}&title=${title}&content=${content}`
        }).then(() => loadNotes());
    } else {
        fetch("save_note.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `title=${title}&content=${content}`
        }).then(() => loadNotes());
    }
}

function deleteNote() {
    if(!currentId) {
        alert("Please open a note first!");
        return;
    }
    if(!confirm("Delete this page?")) return;

    fetch("delete_note.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `id=${currentId}`
    })
    .then(() => {
        currentId = null;
        document.getElementById("title").value = "";
        document.getElementById("content").value = "";
        loadNotes();
    });
}

function logout() {
    fetch("logout.php").then(() => window.location = "login.html");
}

loadNotes();
</script>

</body>
</html>