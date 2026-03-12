<?php
session_start();
include("../config/db.php");

/* if admin already logged in go to dashboard */

if(isset($_SESSION['admin_id'])){
header("Location: dashboard.php");
exit();
}

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,
"SELECT * FROM admin WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($query)==1){

$admin = mysqli_fetch_assoc($query);

$_SESSION['admin_id'] = $admin['id'];

header("Location: dashboard.php");
exit();

}else{

$error="Invalid Admin Credentials";

}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow p-4">

<h3 class="text-center">Admin Login</h3>

<?php
if(isset($error)){
echo "<div class='alert alert-danger'>$error</div>";
}
?>

<form method="POST">

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-dark w-100" name="login">Login</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>