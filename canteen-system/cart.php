<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

/* REMOVE ITEM */

if(isset($_GET['remove'])){

    $index = $_GET['remove'];

    unset($_SESSION['cart'][$index]);

    $_SESSION['cart'] =
    array_values($_SESSION['cart']);
}

?>

<!DOCTYPE html>
<html>
<head>

<title>My Cart</title>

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
<i class="fa-solid fa-house"></i>
Menu
</a>

<a href="cart.php">
<i class="fa-solid fa-cart-shopping"></i>
Cart
</a>

<a href="my_orders.php">

My Orders

</a>



<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</div>

<div class="cart-page">

<h1>
<i class="fa-solid fa-cart-shopping"></i>
Your Cart
</h1>

<?php

$total = 0;

if(isset($_SESSION['cart']) &&
count($_SESSION['cart']) > 0){

?>

<div class="cart-container">

<?php foreach($_SESSION['cart'] as $index => $cart){

    $food_id = $cart['food_id'];

    $query = "SELECT * FROM food_items
              WHERE id='$food_id'";

    $result = mysqli_query($conn,$query);

    $food = mysqli_fetch_assoc($result);

    $subtotal =
    $food['price'] * $cart['quantity'];

    $total += $subtotal;

?>

<div class="cart-card">

<img
src="images/<?php echo $food['image']; ?>"
class="cart-image">

<div class="cart-details">

<h2>
<?php echo $food['food_name']; ?>
</h2>

<p>
Price :
<b>₹<?php echo $food['price']; ?></b>
</p>

<p>
Quantity :
<b><?php echo $cart['quantity']; ?></b>
</p>

<p>
Subtotal :
<b>₹<?php echo $subtotal; ?></b>
</p>

<a
href="cart.php?remove=<?php echo $index; ?>"
class="remove-btn">

<i class="fa-solid fa-trash"></i>

Remove

</a>

</div>

</div>

<?php } ?>

</div>

<div class="total-box">

<h2>

Grand Total :
₹<?php echo $total; ?>

</h2>

<a href="order.php" class="order-btn">

<i class="fa-solid fa-check"></i>

Place Order

</a>

</div>

<?php } else { ?>

<div class="empty-cart">

<h2>
Your Cart Is Empty 🛒
</h2>

<a href="menu.php">

Go To Menu

</a>

</div>

<?php } ?>

</div>

</body>
</html>