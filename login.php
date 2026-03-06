<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "config.php";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        echo "All fields are required";
    }
    else{

        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s",$username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if($user && password_verify($password,$user['password'])){
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();
        }
        else{
            echo "Invalid Username or Password";
        }
    }
}
?>

<h2>Login</h2>

<form method="POST">

Username<br>
<input type="text" name="username" required><br><br>

Password<br>
<input type="password" name="password" required><br><br>

<button type="submit" name="login">Login</button>

</form>

<br>
<a href="register.php">Register Here</a>