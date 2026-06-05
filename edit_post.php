<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM posts WHERE id=$id";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

if(isset($_POST['update'])) {

    $title = $_POST['title'];

    $content = $_POST['content'];

    $update = "UPDATE posts
               SET title='$title',
               content='$content'
               WHERE id=$id";

    if($conn->query($update)) {

        header("Location: index.php");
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

<h1>Edit Post ✏️</h1>

</div>

<div class="card">

<form method="POST">

<input type="text"
name="title"
value="<?php echo $row['title']; ?>">

<textarea name="content"><?php echo $row['content']; ?></textarea>

<button name="update">
Update Post
</button>

</form>

</div>

</div>