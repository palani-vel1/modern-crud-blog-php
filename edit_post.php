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

<form method="POST">

<input type="text" name="title"
value="<?php echo $row['title']; ?>">

<br><br>

<textarea name="content"><?php echo $row['content']; ?></textarea>

<br><br>

<button name="update">Update</button>

</form>