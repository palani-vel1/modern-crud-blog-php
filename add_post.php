<?php
include 'db.php';

if(isset($_POST['submit'])) {

    $title = $_POST['title'];

    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title,content)
            VALUES('$title','$content')";

    if($conn->query($sql)) {

        echo "<div class='success'>Post Added Successfully!</div>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="sidebar">

<div class="logo">
    Blogify
</div>

<a href="dashboard.php">🏠 Dashboard</a>

<a href="add_post.php">➕ Add Post</a>

<a href="index.php">📚 All Posts</a>

<a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

<div class="topbar">

<h1>Add New Post ✍️</h1>

</div>

<div class="card">

<form method="POST">

<input type="text"
name="title"
placeholder="Enter Post Title"
required>

<textarea name="content"
placeholder="Write your content..."></textarea>

<button type="submit" name="submit">
Publish Post
</button>

</form>

</div>

</div>