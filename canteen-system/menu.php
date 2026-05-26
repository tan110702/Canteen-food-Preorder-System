<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

/* ADD TO CART */

if(isset($_POST['add_to_cart'])){

    $food_id = $_POST['food_id'];

    $quantity = $_POST['quantity'];

    $_SESSION['cart'][] = [

        'food_id' => $food_id,
        'quantity' => $quantity
    ];

    $success = "Item Added To Cart";
}

$query = "SELECT * FROM food_items WHERE available=1";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Food Menu</title>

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
<a href="my_orders.php">

My Orders

</a>

<a href="cart.php">
<i class="fa-solid fa-cart-shopping"></i>
Cart
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</div>

<div class="menu-header">

<h1>Delicious Food Menu 🍔</h1>

<p>Preorder your favorite food easily</p>

</div>

<?php if(isset($success)) { ?>

<div class="success-message">

<?php echo $success; ?>

</div>

<?php } ?>

<div class="food-container">

<?php while($food = mysqli_fetch_assoc($result)) { ?>

<div class="food-card">

<div class="image-box">

<img
src="images/<?php echo trim($food['image']); ?>"
class="food-image"
alt="Food Image">

</div>

<div class="food-content">

<h2>
<?php echo $food['food_name']; ?>
</h2>

<p class="price">
₹<?php echo $food['price']; ?>
</p>

<form method="POST">

<input
type="hidden"
name="food_id"
value="<?php echo $food['id']; ?>">

<div class="cart-row">

<input
type="number"
name="quantity"
value="1"
min="1">

<button name="add_to_cart">

<i class="fa-solid fa-cart-plus"></i>

Add

</button>

</div>

</form>

</div>

</div>

<?php } ?>

</div>

</body>
</html>