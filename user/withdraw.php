<?php
session_start();
include "../config/db.php";

$id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$id'"));

if(isset($_POST['withdraw'])){

$amount = $_POST['amount'];

if($amount <= 0){
$msg = "Enter valid amount";
}

elseif($user['balance'] < $amount){
$msg = "Insufficient Balance";
}

else{

mysqli_query($conn,"UPDATE users SET balance = balance - $amount WHERE id='$id'");

mysqli_query($conn,"INSERT INTO transactions(sender_account,receiver_account,amount,type)
VALUES('".$user['account_number']."','SELF','$amount','withdraw')");

$msg = "Withdrawal Successful";

}

}

?>

<!DOCTYPE html>
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">
<?php include("../includes/user_nav.php"); ?>
<h3>Withdraw Money</h3>

<?php if(isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

<form method="POST">

<input type="number" name="amount" class="form-control mb-3" placeholder="Enter Amount">

<button class="btn btn-danger" name="withdraw">Withdraw</button>

</form>

</body>
</html>