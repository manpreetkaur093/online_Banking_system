<?php
session_start();
include "../config/db.php";

/* check if user logged in */

if(!isset($_SESSION['user_id'])){
header("Location: ../login.php");
exit();
}

$id = $_SESSION['user_id'];

/* get logged in user */

$user_query = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($user_query);

if(isset($_POST['transfer'])){

$receiver = trim($_POST['account']);
$amount = trim($_POST['amount']);

/* check receiver account */

$check = mysqli_query($conn,"SELECT * FROM users WHERE account_number='$receiver'");

if(mysqli_num_rows($check) == 0){

$msg = "Receiver account not found";

}

elseif($amount <= 0){

$msg = "Invalid amount";

}

elseif($user['balance'] < $amount){

$msg = "Insufficient balance";

}

else{

/* deduct money */

mysqli_query($conn,
"UPDATE users SET balance = balance - $amount WHERE id='$id'");

/* add money */

mysqli_query($conn,
"UPDATE users SET balance = balance + $amount WHERE account_number='$receiver'");

/* save transaction */

mysqli_query($conn,
"INSERT INTO transactions(sender_account,receiver_account,amount,type)
VALUES('".$user['account_number']."','$receiver','$amount','transfer')");

$msg = "Transfer Successful";

}

}
?>

<html>

<head>

<title>Transfer Money</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body class="container mt-5">

<?php include("../includes/user_nav.php"); ?>

<h3>Transfer Money</h3>

<?php if(isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

<form method="POST">

<input type="text"
name="account"
class="form-control mb-3"
placeholder="Receiver Account Number"
required>

<input type="number"
name="amount"
class="form-control mb-3"
placeholder="Amount"
required>

<button class="btn btn-primary" name="transfer">
Transfer
</button>

</form>

</body>

</html>