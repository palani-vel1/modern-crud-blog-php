<?php
include 'db.php';

$sql = "SELECT * FROM posts";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
?>

<h2><?php echo $row['title']; ?></h2>

<p><?php echo $row['content']; ?></p>

<a href="edit_post.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="delete_post.php?id=<?php echo $row['id']; ?>">Delete</a>

<hr>

<?php
}
?>