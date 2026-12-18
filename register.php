<?php
include "config/db.php";
include "includes/header.php";

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=md5($_POST['password']);

$conn->query("INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')");

header("location:login.php");
}
?>

<form method="POST">

<input name="name" placeholder="Name" required>

<input name="email" placeholder="Email" required>

<input name="password" type="password" placeholder="Password" required>

<button class="btn" name="register">
Register
</button>

</form>

<?php include "includes/footer.php"; ?>