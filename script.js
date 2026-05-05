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
        if(data.length > 0) {
            openNote(data[0].id);
        }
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
        alert("Please open a note first before deleting!");
        return;
    }

    if(!confirm("Are you sure you want to delete this page?")) return;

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

loadNotes();