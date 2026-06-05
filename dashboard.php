<?php
session_start();

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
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

<h1>Welcome, <?php echo $_SESSION['username']; ?> 👋</h1>

<p>Manage your blog posts easily.</p>

</div>

<div class="card">

<h2>Dashboard Overview</h2>

<br>

<p>
This modern CRUD dashboard allows you to create,
read, update and delete blog posts with a stylish UI.
</p>

</div>

</div>