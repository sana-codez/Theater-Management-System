<?php
session_start();
include "config/db.php";
include "includes/header.php";

if(isset($_POST['login'])){

$email = trim($_POST['email']);
$password = md5(trim($_POST['password']));

$sql = "SELECT * FROM users 
WHERE email='$email' AND password='$password'";

$result = $conn->query($sql);

if($result && $result->num_rows == 1){

$row = $result->fetch_assoc();

$_SESSION['user_id'] = $row['id'];
$_SESSION['user'] = $row['email'];

header("Location: index.php");
exit();

}else{

echo "<h3 style='text-align:center;color:red'>
Invalid Login Details
</h3>";

}

}
?>

<form method="POST">

<input name="email" placeholder="Email" required>

<input name="password" type="password" placeholder="Password" required>

<button class="btn" name="login">
Login
</button>

</form>

<?php include "includes/footer.php"; ?>