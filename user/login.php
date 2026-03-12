<?php
session_start();
include("../config/db.php");

$error="";

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn,
"SELECT * FROM users WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($query)==1){

$user = mysqli_fetch_assoc($query);

$_SESSION['user_id']=$user['id'];
$_SESSION['user_name']=$user['name'];
$_SESSION['account_number']=$user['account_number'];


header("Location: dashboard.php");
exit();

}
else{

$error="Invalid Email or Password";

}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>User Login</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow p-4">

<h3 class="text-center mb-4">User Login</h3>

<?php
if($error!=""){
echo "<div class='alert alert-danger'>$error</div>";
}
?>

<form method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-primary w-100">
Login
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>