<?php
include 'db.php';

if(isset($_POST['register'])) {

    $username = $_POST['username'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(username,password)
            VALUES('$username','$password')";

    if($conn->query($sql)) {

        echo "<div class='success'>Registration Successful!</div>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="main">

<div class="card">

<h1>🚀 Register</h1>

<br>

<form method="POST">

<input type="text"
name="username"
placeholder="Choose Username"
required>

<input type="password"
name="password"
placeholder="Choose Password"
required>

<button type="submit" name="register">
Register
</button>

</form>

</div>

</div>