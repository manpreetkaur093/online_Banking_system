<?php
include("config/db.php");

if(isset($_POST['register'])){

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);
$role = $_POST['role'];

if($role=="user"){

$account_number = "ACC".rand(1000,9999);

$query = "INSERT INTO users(name,email,password,account_number,balance)
VALUES('$name','$email','$password','$account_number',0)";

mysqli_query($conn,$query);

}

if($role=="admin"){

$query = "INSERT INTO admin(username,email,password)
VALUES('$name','$email','$password')";

mysqli_query($conn,$query);

}

/* redirect to login */

header("Location: login.php");
exit();

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow p-4">

<h3 class="text-center mb-4">Create Account</h3>

<form method="POST">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Register As</label>

<select name="role" class="form-control">

<option value="user">User</option>
<option value="admin">Admin</option>

</select>

</div>

<button type="submit" name="register" class="btn btn-success w-100">
Register
</button>

</form>

<hr>

<p class="text-center">
Already have an account? <a href="login.php">Login</a>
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