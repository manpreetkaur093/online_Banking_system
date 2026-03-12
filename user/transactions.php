<?php
session_start();
include("../config/db.php");

/* check login */

if(!isset($_SESSION['user_id'])){
header("Location: ../login.php");
exit();
}

$id = $_SESSION['user_id'];

/* get user account number */

$user_query = mysqli_query($conn,"SELECT account_number FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($user_query);

$account_number = $user['account_number'];

/* get transactions */

$query = mysqli_query($conn,
"SELECT * FROM transactions 
WHERE sender_account='$account_number' 
OR receiver_account='$account_number'
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>

<title>Transaction History</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<?php include("../includes/user_nav.php"); ?>

<h3>Transaction History</h3>

<table class="table table-bordered mt-3">

<tr>
<th>Sender</th>
<th>Receiver</th>
<th>Amount</th>
<th>Type</th>
</tr>

<?php

if(mysqli_num_rows($query)>0){

while($row=mysqli_fetch_assoc($query)){

echo "<tr>";

echo "<td>".$row['sender_account']."</td>";
echo "<td>".$row['receiver_account']."</td>";
echo "<td>".$row['amount']."</td>";
echo "<td>".$row['type']."</td>";

echo "</tr>";

}

}else{

echo "<tr><td colspan='4' class='text-center'>No Transactions Found</td></tr>";

}

?>

</table>

</div>

</body>
</html>