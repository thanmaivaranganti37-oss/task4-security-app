<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include "config.php";

/* Check if user logged in */
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

/* Fetch posts */
$sql = "SELECT * FROM posts";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
<title>Dashboard</title>
</head>

<body>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<br>

<a href="add_post.php">Add Post</a> |
<a href="logout.php">Logout</a>

<hr>

<h3>All Posts</h3>

<?php

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

echo "<h4>".$row['title']."</h4>";
echo "<p>".$row['content']."</p>";

echo "<a href='edit_post.php?id=".$row['id']."'>Edit</a> ";

if($_SESSION['role'] == 'admin'){
echo "| <a href='delete_post.php?id=".$row['id']."'>Delete</a>";
}

echo "<hr>";

}

}else{

echo "No posts available";

}

?>

</body>
</html>