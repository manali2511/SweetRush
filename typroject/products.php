<?php
session_start();
include "config/db.php";

// get category & type
$category = isset($_GET['category']) ? $_GET['category'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';

$search = isset($_GET['search']) ? $_GET['search'] : '';

if(!empty($search)){
    // 🔍 SEARCH HAS PRIORITY
    $query = "SELECT * FROM products WHERE name LIKE '%$search%'";
}
else if($category && $type){
    $query = "SELECT * FROM products WHERE category='$category' AND type='$type'";
}
else if($category){
    $query = "SELECT * FROM products WHERE category='$category'";
}
else{
    $query = "SELECT * FROM products";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo ucfirst($category); ?> Menu</title>

<style>

body{
font-family:Arial;
margin:0;
background:#fff;
}

/* HEADER */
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

/* TITLE */
.title{
text-align:center;
margin:30px;
font-size:32px;
color:#ff6f91;
}

/* FILTER BUTTONS (ONLY FOR CAKES) */
.filters{
text-align:center;
margin-bottom:20px;
}

.filters a{
margin:5px;
padding:8px 15px;
border-radius:20px;
background:#ffe4ec;
text-decoration:none;
color:black;
transition:0.3s;
}

.filters a:hover{
background:#ff6f91;
color:white;
}

/* GRID */
.product-container{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:30px;
padding:40px;
}

/* CARD */
.card{
background:#fff0f3;
padding:20px;
border-radius:20px;
text-align:center;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
transition:0.3s;
}

.card:hover{
transform:scale(1.05);
}

/* IMAGE */
.card img{
width:100%;
height:200px;
object-fit:cover;
border-radius:15px;
}

/* NAME */
.card h3{
margin:10px 0;
}

/* PRICE */
.price{
color:#ff6f91;
font-weight:bold;
margin-bottom:10px;
}

/* BUTTON */
.card button{
padding:10px 20px;
border:none;
border-radius:20px;
background:#ff6f91;
color:white;
cursor:pointer;
transition:0.3s;
}

.card button:hover{
background:#ff3f6c;
}

/* POPUP */
.popup{
position:fixed;
top:20px;
left:50%;
transform:translateX(-50%);
background:#4CAF50;
color:white;
padding:12px 20px;
border-radius:8px;
z-index:1000;
}

/* EMPTY */
.empty{
text-align:center;
margin-top:50px;
font-size:18px;
color:gray;
}

</style>

</head>

<body>

<!-- HEADER -->
<div class="header">
<a href="<?php echo ($category=='cake') ? 'cake.php' : 'index.php'; ?>">← Back</a>
<a href="cart.php">🛒 Cart</a>
</div>

<!-- TITLE -->
<h2 class="title">
<?php echo $category ? ucfirst($category)." Menu" : "Our Products"; ?>
</h2>

<!-- CAKE FILTERS -->
<?php if($category == 'cake'){ ?>
<div class="filters">
    <a href="products.php?category=cake">All</a>
    <a href="products.php?category=cake&type=cheesecake">Cheesecake</a>
    <a href="products.php?category=cake&type=cupcake">Cupcake</a>
    <a href="products.php?category=cake&type=muffin">Muffin</a>
    <a href="products.php?category=cake&type=brownie">Brownie</a>
</div>
<?php } ?>

<!-- POPUP -->
<?php if(isset($_SESSION['cart_msg'])){ ?>
<div id="popup" class="popup">
<?php echo $_SESSION['cart_msg']; ?>
</div>
<?php unset($_SESSION['cart_msg']); } ?>

<!-- PRODUCTS -->
<div class="product-container">

<?php 
if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){ ?>

<div class="card">

<img src="<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p class="price">₹<?php echo $row['price']; ?></p>

<a href="add_to_cart.php?id=<?php echo $row['id']; ?>">
<button>Add to Cart</button>
</a>

</div>

<?php } 

}else{
echo "<p class='empty'>No products available</p>";
}
?>

</div>

<!-- AUTO HIDE POPUP -->
<script>
setTimeout(function(){
var popup = document.getElementById("popup");
if(popup){
popup.style.opacity = "0";
setTimeout(()=>popup.style.display="none",500);
}
},2000);
</script>

</body>
</html>