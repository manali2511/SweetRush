<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_POST['add'])){

$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];
$type = $_POST['type'];

// IMAGE UPLOAD
$image_name = $_FILES['image']['name'];
$tmp_name = $_FILES['image']['tmp_name'];

$folder = "uploads/" . $image_name;

// move image
move_uploaded_file($tmp_name, $folder);

// insert query
$query = "INSERT INTO products(name,price,category,type,image)
VALUES('$name','$price','$category','$type','$folder')";

mysqli_query($conn,$query);

echo "<script>alert('Product Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
body{
font-family:Arial;
background:#fff0f5;
text-align:center;
}

.form-box{
background:white;
padding:30px;
width:320px;
margin:80px auto;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

input, select{
width:90%;
padding:10px;
margin:10px;
border-radius:8px;
border:1px solid #ccc;
}

button{
padding:10px 20px;
background:#ff6f91;
color:white;
border:none;
border-radius:20px;
cursor:pointer;
}

button:hover{
background:#ff3f6c;
}
</style>

</head>

<body>

<div class="form-box">
<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Product Name" required>

<input type="number" name="price" placeholder="Price" required>

<select name="category">
<option value="donut">Donut</option>
<option value="cake">Cake</option>
<option value="cookie">Cookie</option>
<option value="waffle">Waffle</option>
<option value="croissant">Croissant</option>
<option value="chocolate">Chocolate Bowl</option>
</select>

<input type="text" name="type" placeholder="Type (only for cakes)">

<!-- IMAGE UPLOAD -->
<input type="file" name="image" required>

<button name="add">Add Product</button>

</form>

</div>

</body>
</html>