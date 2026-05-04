<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body{
font-family:Arial;
background:#fff0f5;
text-align:center;
}

.container{
margin-top:100px;
}

a{
display:block;
margin:15px auto;
width:200px;
padding:12px;
background:#ff6f91;
color:white;
text-decoration:none;
border-radius:10px;
}

a:hover{
background:#ff3f6c;
}
</style>

</head>

<body>

<div class="container">
<h2>Admin Panel</h2>

<a href="add_product.php">➕ Add Product</a>
<a href="manage_products.php">📦 Manage Products</a>
<a href="index.php">🏠 Back to Home</a>
<a href="admin_logout.php">🚪 Logout</a>

</div>

</body>
</html>