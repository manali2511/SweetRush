<?php
session_start();
include "config/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}


$result = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>

<head>
<title>Manage Products</title>

<style>

 .header{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 30px;
background:#ffffff;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.header a{
text-decoration:none;
color:#ff6f91;
font-weight:bold;
}

.header h2{
margin:0;
color:#333;
}   

body{
font-family:Arial;
background:#fff0f5;
}

/* TABLE BOX */
.table-box{
width:95%;
margin:30px auto;
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
overflow-x:auto;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
}

th, td{
padding:12px;
text-align:center;
}

th{
background:#ff6f91;
color:white;
}

tr:nth-child(even){
background:#f9f9f9;
}

img{
border-radius:5px;
}

td a{
text-decoration:none;
padding:5px 10px;
border-radius:5px;
font-size:14px;
}

td a:first-child{
background:#4CAF50;
color:white;
}

td a:last-child{
background:#ff4d4d;
color:white;
}

#msg{
background:#ffdddd;
color:red;
padding:10px;
text-align:center;
border-radius:8px;
margin:15px;
transition: opacity 0.5s ease;
}

</style>

</head>

<body>

<?php if(isset($_SESSION['msg'])){ ?>
<div id="msg">
<?php echo $_SESSION['msg']; ?>
</div>
<?php unset($_SESSION['msg']); } ?>

<!-- HEADER -->
<div class="header">
    <a href="admin.php">← Back</a>
    <h2>Manage Products</h2>
    <a href="index.php">🏠 Home</a>
</div>

<div class="table-box">

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Category</th>
<th>Type</th>
<th>Image</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['price']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['type']; ?></td>
<td><img src="<?php echo $row['image']; ?>" width="50"></td>

<td>
<a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>    
<a href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</div>

<script>
setTimeout(function(){
    var msg = document.getElementById("msg");
    if(msg){
        msg.style.opacity = "0";
        setTimeout(function(){
            msg.style.display = "none";
        }, 500);
    }
}, 3000);
</script>

</body>
</html>