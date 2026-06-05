<?php
include 'db.php';

$limit = 3;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

$sql = "SELECT * FROM posts LIMIT $start, $limit";

$result = $conn->query($sql);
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

<h1>All Blog Posts 📚</h1>

<p>Manage your content beautifully.</p>

</div>

<?php
while($row = $result->fetch_assoc()) {
?>

<div class="post">

<h2><?php echo $row['title']; ?></h2>

<p><?php echo $row['content']; ?></p>

<div class="actions">

<a href="edit_post.php?id=<?php echo $row['id']; ?>">
✏️ Edit
</a>

<a href="delete_post.php?id=<?php echo $row['id']; ?>">
🗑 Delete
</a>

</div>

</div>

<?php
}

$total_query = "SELECT COUNT(*) AS total FROM posts";

$total_result = $conn->query($total_query);

$total_row = $total_result->fetch_assoc();

$total_posts = $total_row['total'];

$total_pages = ceil($total_posts / $limit);

echo "<div class='pagination'>";

for($i = 1; $i <= $total_pages; $i++) {

    echo "<a href='index.php?page=$i'>$i</a>";
}

echo "</div>";
?>

</div>