<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "config.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != 'admin'){
    echo "Only admin can add posts";
    exit();
}

if(isset($_POST['add'])){

$title = trim($_POST['title']);
$content = trim($_POST['content']);

if(empty($title) || empty($content)){
    echo "All fields are required";
}else{

$stmt = $conn->prepare("INSERT INTO posts (title,content) VALUES (?,?)");

$stmt->bind_param("ss",$title,$content);

$stmt->execute();

echo "Post added successfully";

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Post</title>
</head>

<body>

<h2>Add Post</h2>

<form method="POST">

Title<br>
<input type="text" name="title" required minlength="3">

<br><br>

Content<br>
<textarea name="content" required></textarea>

<br><br>

<button name="add">Add Post</button>

</form>

<br>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>