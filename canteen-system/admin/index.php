<?php
session_start();
include '../includes/db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = "SELECT * FROM admin
              WHERE email='$email'
              AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)>0){

        $_SESSION['admin'] = true;

        header("Location: dashboard.php");

    }else{
        echo "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Admin Login</h1>

<form method="POST">

<input type="email" name="email"
placeholder="Email" required><br><br>

<input type="password" name="password"
placeholder="Password" required><br><br>

<button name="login">Login</button>

</form>

</body>
</html>