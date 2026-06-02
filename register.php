<?php
include 'db.php';

if(isset($_POST['register'])) {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(username, password)
            VALUES('$username', '$password')";

    if($conn->query($sql)) {
        echo "Registration Successful!";
    } else {
        echo "Error";
    }
}
?>

<form method="POST">
    <h2>Register</h2>

    <input type="text" name="username" placeholder="Username" required><br><br>

    <input type="password" name="password" placeholder="Password" required><br><br>

    <button name="register">Register</button>
</form>