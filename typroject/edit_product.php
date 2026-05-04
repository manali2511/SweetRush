<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}


$id = $_GET['id'];

// fetch product
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

// update logic
if(isset($_POST['update'])){

$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];
$type = $_POST['type'];

// image upload (optional)
if(!empty($_FILES['image']['name'])){
    $image = "uploads/" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], $image);

    $query = "UPDATE products SET 
    name='$name',
    price='$price',
    category='$category',
    type='$type',
    image='$image'
    WHERE id='$id'";
}else{
    $query = "UPDATE products SET 
    name='$name',
    price='$price',
    category='$category',
    type='$type'
    WHERE id='$id'";
}

mysqli_query($conn,$query);

header("Location: manage_products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>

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
<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" value="<?php echo $row['name']; ?>" required>

<input type="number" name="price" value="<?php echo $row['price']; ?>" required>

<select name="category">
<option value="donut" <?php if($row['category']=='donut') echo 'selected'; ?>>Donut</option>
<option value="cake" <?php if($row['category']=='cake') echo 'selected'; ?>>Cake</option>
<option value="cookie" <?php if($row['category']=='cookie') echo 'selected'; ?>>Cookie</option>
<option value="waffle" <?php if($row['category']=='waffle') echo 'selected'; ?>>Waffle</option>
<option value="croissant" <?php if($row['category']=='croissant') echo 'selected'; ?>>Croissant</option>
<option value="chocolate" <?php if($row['category']=='chocolate') echo 'selected'; ?>>Chocolate bowl</option>
</select>

<input type="text" name="type" value="<?php echo $row['type']; ?>">

<br>
<p>Current Image:</p>
<img src="<?php echo $row['image']; ?>" width="80">

<br><br>
<input type="file" name="image">

<br><br>
<button name="update">Update Product</button>

</form>

</div>

</body>
</html>