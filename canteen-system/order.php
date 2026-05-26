<?php

session_start();

include 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['cart'])){
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$total = 0;

/* CALCULATE TOTAL */

foreach($_SESSION['cart'] as $cart){

    $food_id = $cart['food_id'];

    $quantity = $cart['quantity'];

    $food_query =
    mysqli_query(
    $conn,
    "SELECT * FROM food_items
    WHERE id='$food_id'"
    );

    $food =
    mysqli_fetch_assoc($food_query);

    $total +=
    $food['price'] * $quantity;
}

/* GENERATE ORDER CODE */

$order_code =
"CNT" . date("YmdHis");

/* INSERT ORDER */

$order_query = "
INSERT INTO orders
(user_id,total,order_code,status)
VALUES
(
'$user_id',
'$total',
'$order_code',
'Preparing'
)
";

mysqli_query($conn,$order_query);

/* GET ORDER ID */

$order_id =
mysqli_insert_id($conn);

/* INSERT ORDER DETAILS */

foreach($_SESSION['cart'] as $cart){

    $food_id = $cart['food_id'];

    $quantity = $cart['quantity'];

    $detail_query = "
    INSERT INTO order_details
    (order_id,food_id,quantity)
    VALUES
    (
    '$order_id',
    '$food_id',
    '$quantity'
    )
    ";

    mysqli_query($conn,$detail_query);
}

/* CLEAR CART */

unset($_SESSION['cart']);

?>

<!DOCTYPE html>
<html>

<head>

<title>Order Success</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="success-page">

<div class="success-card">

<h1>

✅ Order Placed Successfully

</h1>

<p>

<b>Order ID :</b>

<?php echo $order_code; ?>

</p>

<p>

<b>Status :</b>

Preparing 🍳

</p>

<a href="menu.php">

Order More Food

</a>

</div>

</div>

</body>

</html>