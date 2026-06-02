<?php
include 'db.php';

if(isset($_POST['submit'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title, content)
            VALUES('$title', '$content')";

    if($conn->query($sql)) {
        echo "Post Added!";
    }
}
?>

<form method="POST">

    <h2>Add Post</h2>

    <input type="text" name="title" placeholder="Title" required><br><br>

    <textarea name="content" placeholder="Content"></textarea><br><br>

    <button name="submit">Add Post</button>

</form>