<?php
session_start();
include "../config/db.php";
include "../includes/header.php";

$id=$_SESSION['user_id'];

$result=mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$user=mysqli_fetch_assoc($result);
?>

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card p-4">

<h3>User Profile</h3>

<p><strong>Name:</strong> <?php echo $user['name']; ?></p>

<p><strong>Email:</strong> <?php echo $user['email']; ?></p>

<p><strong>Account Number:</strong> <?php echo $user['account_number']; ?></p>

<p><strong>Balance:</strong> $<?php echo $user['balance']; ?></p>

</div>

</div>
</div>

<?php include "../includes/footer.php"; ?>