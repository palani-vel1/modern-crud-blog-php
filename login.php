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
            echo "Wrong Password";
        }

    } else {
        echo "User Not Found";
    }
}
?>

<form method="POST">

    <h2>Login</h2>

    <input type="text" name="username" placeholder="Username" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit" name="login">Login</button>

</form>