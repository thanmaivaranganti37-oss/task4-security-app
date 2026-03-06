<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include "config.php";

$id = $_GET['id'];

/* Fetch post */
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

/* Update post */
if(isset($_POST['update'])){

$title = $_POST['title'];
$content = $_POST['content'];

if(empty($title) || empty($content)){
    echo "All fields required";
}
else{

$update = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
$update->bind_param("ssi",$title,$content,$id);
$update->execute();

echo "Post updated successfully";

}
}
?>

<h2>Edit Post</h2>

<form method="POST">

Title<br>
<input type="text" name="title" value="<?php echo $post['title']; ?>" required>
<br><br>

Content<br>
<textarea name="content" required><?php echo $post['content']; ?></textarea>
<br><br>

<button name="update">Update Post</button>

</form>

<br>

<a href="dashboard.php">Back to Dashboard</a>