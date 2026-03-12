<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$id = $_SESSION['user_id'];

$query = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>

<head>

<title>User Dashboard</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="#">Online Bank</a>

<div>

<a href="deposit.php" class="btn btn-light btn-sm m-1">Deposit</a>
<a href="withdraw.php" class="btn btn-light btn-sm m-1">Withdraw</a>
<a href="transfer.php" class="btn btn-light btn-sm m-1">Transfer</a>
<a href="transactions.php" class="btn btn-light btn-sm m-1">Transactions</a>
<a href="../logout.php" class="btn btn-danger btn-sm m-1">Logout</a>

</div>

</div>

</nav>


<!-- Dashboard Content -->

<div class="container mt-5">

<h3>Welcome, <?php echo $user['name']; ?> 👋</h3>

<div class="row mt-4">

<!-- Balance Card -->

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>Account Balance</h5>

<h2 class="text-success">
₹ <?php echo $user['balance']; ?>
</h2>

</div>

</div>

</div>

<!-- Account Number -->

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>Account Number</h5>

<h4><?php echo $user['account_number']; ?></h4>

</div>

</div>

</div>

<!-- Quick Actions -->

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>Quick Actions</h5>

<a href="deposit.php" class="btn btn-success btn-sm m-1">Deposit</a>

<a href="withdraw.php" class="btn btn-danger btn-sm m-1">Withdraw</a>

<a href="transfer.php" class="btn btn-primary btn-sm m-1">Transfer</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>