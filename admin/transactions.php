<?php
include "../config/db.php";

$result = mysqli_query($conn,"SELECT * FROM transactions");
?>

<html>

<head>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body class="container mt-5">
    <?php include("../includes/admin_nav.php"); ?>

<h2>All Transactions</h2>

<table class="table table-striped">

<tr>

<th>Sender</th>
<th>Receiver</th>
<th>Amount</th>
<th>Type</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

echo "<tr>
<td>".$row['sender_account']."</td>
<td>".$row['receiver_account']."</td>
<td>".$row['amount']."</td>
<td>".$row['type']."</td>
</tr>";

}

?>

</table>

</body>

</html>