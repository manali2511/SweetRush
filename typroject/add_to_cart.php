<?php
session_start();
include "config/db.php";

// 🚫 NOT LOGGED IN
if(empty($_SESSION['user_id'])){
    echo "<script>
    alert('Please login first!');
    window.location.href='login.php';
    </script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'];

// check if product already in cart
$check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");

if(mysqli_num_rows($check) > 0){
    // increase quantity
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'");
}else{
    // insert new
    mysqli_query($conn, "INSERT INTO cart(user_id, product_id, quantity) VALUES('$user_id','$product_id',1)");
}

$_SESSION['cart_msg'] = "Added to cart!";
header("Location: cart.php");
?>