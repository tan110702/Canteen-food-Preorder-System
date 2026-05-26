<?php

session_start();

include '../includes/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

/* TOTAL FOODS */

$food_query =
mysqli_query($conn,
"SELECT COUNT(*) as total FROM food_items");

$food_data =
mysqli_fetch_assoc($food_query);

/* TOTAL ORDERS */

$order_query =
mysqli_query($conn,
"SELECT COUNT(*) as total FROM orders");

$order_data =
mysqli_fetch_assoc($order_query);

/* TOTAL USERS */

$user_query =
mysqli_query($conn,
"SELECT COUNT(*) as total FROM users");

$user_data =
mysqli_fetch_assoc($user_query);

/* TOTAL REVENUE */

$revenue_query =
mysqli_query($conn,
"SELECT SUM(total) as revenue FROM orders");

$revenue_data =
mysqli_fetch_assoc($revenue_query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="../css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="navbar">

<h2>

<i class="fa-solid fa-user-shield"></i>

Admin Panel

</h2>

<div>

<a href="dashboard.php">Dashboard</a>

<a href="add_food.php">Add Food</a>

<a href="orders.php">Orders</a>

<a href="logout.php">Logout</a>

</div>

</div>

<div class="admin-dashboard">

<h1>

<i class="fa-solid fa-chart-line"></i>

Dashboard Overview

</h1>

<div class="dashboard-cards">

<div class="dashboard-card">

<i class="fa-solid fa-burger"></i>

<h2>
<?php echo $food_data['total']; ?>
</h2>

<p>Total Foods</p>

</div>

<div class="dashboard-card">

<i class="fa-solid fa-cart-shopping"></i>

<h2>
<?php echo $order_data['total']; ?>
</h2>

<p>Total Orders</p>

</div>

<div class="dashboard-card">

<i class="fa-solid fa-users"></i>

<h2>
<?php echo $user_data['total']; ?>
</h2>

<p>Total Users</p>

</div>

<div class="dashboard-card">

<i class="fa-solid fa-indian-rupee-sign"></i>

<h2>
₹<?php echo $revenue_data['revenue'] ?? 0; ?>
</h2>

<p>Total Revenue</p>

</div>

</div>

</div>

</body>
</html>