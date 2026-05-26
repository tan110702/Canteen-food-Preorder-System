<?php

session_start();

include 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT *
FROM orders
WHERE user_id='$user_id'
ORDER BY id DESC
";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="navbar">

<h2>

<i class="fa-solid fa-utensils"></i>

Canteen System

</h2>

<div>

<a href="menu.php">

Menu

</a>

<a href="cart.php">

Cart

</a>

<a href="my_orders.php">

My Orders

</a>

<a href="logout.php">

Logout

</a>

</div>

</div>

<div class="admin-orders-page">

<h1>

<i class="fa-solid fa-bag-shopping"></i>

My Orders

</h1>

<?php if(mysqli_num_rows($result) > 0){ ?>

<div class="orders-wrapper">

<table class="modern-orders-table">

<tr>

<th>Order ID</th>

<th>Total</th>

<th>Status</th>

<th>Order Time</th>

</tr>

<?php while($order =
mysqli_fetch_assoc($result)) { ?>

<tr>

<td>

<?php echo $order['order_code']; ?>

</td>

<td>

₹<?php echo $order['total']; ?>

</td>

<td>

<?php

$status = $order['status'];

if($status == "Preparing"){
    $class = "preparing";
}
elseif($status == "Ready"){
    $class = "ready";
}
else{
    $class = "delivered";
}

?>

<span class="status-badge <?php echo $class; ?>">

<?php echo $status; ?>

</span>

</td>

<td>

<?php echo $order['order_time']; ?>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php } else { ?>

<div class="empty-orders">

<i class="fa-solid fa-box-open"></i>

<h2>No Orders Found</h2>

</div>

<?php } ?>

</div>

</body>
</html>