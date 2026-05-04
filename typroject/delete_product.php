<?php
session_start();
include "config/db.php";

// check if id is passed
if(isset($_GET['id'])){

    $id = $_GET['id'];

    // delete query
    $query = "DELETE FROM products WHERE id='$id'";
    mysqli_query($conn, $query);

    // success message
    $_SESSION['msg'] = "Product deleted successfully!";

    // redirect back
    header("Location: manage_products.php");
    exit();

}else{
    echo "Invalid Request!";
}
?>