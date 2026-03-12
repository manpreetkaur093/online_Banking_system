<?php
session_start();
include("config/db.php");

$error="";

if(isset($_POST['login'])){

$email = trim($_POST['email']);
$password = trim($_POST['password']);

/* check admin */

$admin_query = mysqli_query($conn,"SELECT * FROM admin WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($admin_query)==1){

$admin = mysqli_fetch_assoc($admin_query);

$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_name'] = $admin['username'];

header("Location: admin/dashboard.php");
exit();

}

/* check user */

$user_query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($user_query)==1){

$user = mysqli_fetch_assoc($user_query);

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];

header("Location: user/dashboard.php");
exit();

}

$error="Invalid Email or Password";

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow p-4">

<h3 class="text-center mb-4">Login</h3>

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

<hr>

<p class="text-center">
Don't have an account? <a href="register.php">Register</a>
</p>

<div class="text-center">
<a href="index.php" class="btn btn-secondary">
Back to Home
</a>
</div>

</div>

</div>

</div>

</div>

</body>
</html>