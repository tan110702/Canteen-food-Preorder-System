<?php

session_start();

include '../includes/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

/* FETCH ORDERS */

$query = "
SELECT orders.*, users.name
FROM orders
JOIN users
ON orders.user_id = users.id
ORDER BY orders.id DESC
";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Orders</title>

<link rel="stylesheet" href="../css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<h2>

<i class="fa-solid fa-user-shield"></i>

Admin Panel

</h2>

<div>

<a href="dashboard.php">

Dashboard

</a>

<a href="add_food.php">

Add Food

</a>

<a href="orders.php">

Orders

</a>

<a href="logout.php">

Logout

</a>

</div>

</div>

<!-- ORDERS PAGE -->

<div class="admin-orders-page">

<h1>

<i class="fa-solid fa-bag-shopping"></i>

Manage Orders

</h1>

<?php if(mysqli_num_rows($result) > 0){ ?>

<div class="orders-wrapper">

<table class="modern-orders-table">

<tr>

<th>Order ID</th>

<th>Customer</th>

<th>Total</th>

<th>Items</th>

<th>Status</th>

<th>Order Time</th>

<th>Actions</th>

</tr>

<?php while($order = mysqli_fetch_assoc($result)) { ?>

<tr>

<!-- ORDER CODE -->

<td>

<?php echo $order['order_code']; ?>

</td>

<!-- CUSTOMER -->

<td>

<?php echo $order['name']; ?>

</td>

<!-- TOTAL -->

<td>

₹<?php echo $order['total']; ?>

</td>

<!-- ITEMS -->

<td>

<?php

$order_id = $order['id'];

$item_query = "
SELECT food_items.food_name,
order_details.quantity
FROM order_details
JOIN food_items
ON order_details.food_id = food_items.id
WHERE order_details.order_id='$order_id'
";

$item_result = mysqli_query($conn,$item_query);

while($item = mysqli_fetch_assoc($item_result)){

    echo
    "<div class='order-items'>🍔 "
    . $item['food_name']
    . " × "
    . $item['quantity']
    . "</div>";
}

?>

</td>

<!-- STATUS -->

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

<!-- ORDER TIME -->

<td>

<?php echo $order['order_time']; ?>

</td>

<!-- ACTION BUTTONS -->

<td>

<div class="order-action-buttons">

<a
href="update_status.php?id=<?php echo $order['id']; ?>&status=Preparing"
class="prepare-btn">

Preparing

</a>

<a
href="update_status.php?id=<?php echo $order['id']; ?>&status=Ready"
class="ready-btn">

Ready

</a>

<a
href="update_status.php?id=<?php echo $order['id']; ?>&status=Delivered"
class="deliver-btn">

Delivered

</a>

</div>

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