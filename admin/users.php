<?php
include "../config/db.php";
include "../includes/header.php";
include("../includes/admin_nav.php"); 
$result=mysqli_query($conn,"SELECT * FROM users");
?>

<h3>All Users</h3>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Account</th>
<th>Balance</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['account_number']; ?></td>

<td>$<?php echo $row['balance']; ?></td>
<td>
<a href="delete_user.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm">Delete</a>
</td>

</tr>

<?php } ?>

</table>

<?php include "../includes/footer.php"; ?>