<?php

session_start();

include '../includes/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['status'])){

    $id = intval($_GET['id']);

    $status = $_GET['status'];

    $query = "
    UPDATE orders
    SET status='$status'
    WHERE id='$id'
    ";

    mysqli_query($conn,$query);
}

header("Location: orders.php");

?>