<?php
include "config.php";

if(isset($_POST['register'])){

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

$stmt = $conn->prepare("INSERT INTO users(username,email,password,role) VALUES(?,?,?,?)");

$stmt->bind_param("ssss",$username,$email,$password,$role);

if($stmt->execute()){
echo "Registered Successfully";
}else{
echo "Error: " . $stmt->error;
}

}
?>

<h2>Register</h2>

<form method="POST">

Username<br>
<input type="text" name="username" required><br><br>

Email<br>
<input type="email" name="email" required><br><br>

Password<br>
<input type="password" name="password" required><br><br>

Role<br>
<select name="role">
<option value="editor">Editor</option>
<option value="admin">Admin</option>
</select>

<br><br>

<button type="submit" name="register">Register</button>

</form>

<br>

<a href="login.php">Login Here</a>