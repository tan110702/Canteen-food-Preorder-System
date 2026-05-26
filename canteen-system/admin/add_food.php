<?php

session_start();

include '../includes/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

$message = "";

if(isset($_POST['add_food'])){

    $food_name = $_POST['food_name'];

    $price = $_POST['price'];

    $image = $_FILES['image']['name'];

    $temp = $_FILES['image']['tmp_name'];

    move_uploaded_file(
        $temp,
        "../images/".$image
    );

    $query = "
    INSERT INTO food_items
    (food_name,price,image)
    VALUES
    ('$food_name','$price','$image')
    ";

    mysqli_query($conn,$query);

    $message = "Food Added Successfully";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Food</title>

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

<div class="add-food-page">

<div class="food-form-card">

<h1>

<i class="fa-solid fa-bowl-food"></i>

Add New Food

</h1>

<?php if($message != "") { ?>

<div class="success-message">

<?php echo $message; ?>

</div>

<?php } ?>

<form method="POST"
enctype="multipart/form-data">

<input
type="text"
name="food_name"
placeholder="Food Name"
required>

<input
type="number"
name="price"
placeholder="Price"
required>

<input
type="file"
name="image"
required>

<button name="add_food">

<i class="fa-solid fa-plus"></i>

Add Food

</button>

</form>

</div>

</div>

</body>
</html>