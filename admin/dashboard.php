<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

/* Statistics */

$totalUsers = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));

$totalDeposits = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM transactions WHERE type='deposit'"));

$totalWithdrawals = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM transactions WHERE type='withdraw'"));

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<span class="navbar-brand">Admin Panel</span>

<a href="../logout.php" class="btn btn-danger">Logout</a>

</div>

</nav>

<!-- Dashboard -->

<div class="container mt-5">

<h3 class="mb-4">Admin Dashboard</h3>

<div class="row">

<!-- Total Users -->

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>Total Users</h5>

<h2 class="text-primary"><?php echo $totalUsers; ?></h2>

</div>

</div>

</div>

<!-- Deposits -->

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>Total Deposits</h5>

<h2 class="text-success"><?php echo $totalDeposits; ?></h2>

</div>

</div>

</div>

<!-- Withdrawals -->

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>Total Withdrawals</h5>

<h2 class="text-danger"><?php echo $totalWithdrawals; ?></h2>

</div>

</div>

</div>

</div>

<!-- Chart -->

<div class="card mt-5 shadow">

<div class="card-body">

<h5 class="mb-4">Transaction Overview</h5>

<canvas id="chart"></canvas>

</div>

</div>

</div>

<script>

const ctx = document.getElementById('chart');

new Chart(ctx, {

type: 'bar',

data: {

labels: ['Users','Deposits','Withdrawals'],

datasets: [{

label: 'System Statistics',

data: [
<?php echo $totalUsers ?>,
<?php echo $totalDeposits ?>,
<?php echo $totalWithdrawals ?>
]

}]

}

});

</script>

</body>

</html>