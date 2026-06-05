<?php
session_start();
include 'db.php';

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";

    $result = $conn->query($sql);

    if($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])) {

            $_SESSION['username'] = $username;

            header("Location: dashboard.php");
            exit();

        } else {
            echo "<div class='success'>Wrong Password</div>";
        }
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="main">

<div class="card">

<h1>🔐 Login</h1>

<br>

<form method="POST">

<input type="text"
name="username"
placeholder="Enter Username"
required>

<input type="password"
name="password"
placeholder="Enter Password"
required>

<button type="submit" name="login">
Login
</button>

</form>

</div>

</div>