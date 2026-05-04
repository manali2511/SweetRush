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

// INCREASE
if(isset($_GET['inc'])){
    $pid = $_GET['inc'];
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$pid'");
}

// DECREASE
if(isset($_GET['dec'])){
    $pid = $_GET['dec'];

    $res = mysqli_query($conn, "SELECT quantity FROM cart WHERE user_id='$user_id' AND product_id='$pid'");
    $data = mysqli_fetch_assoc($res);

    if($data){
    if($data['quantity'] > 1){
        mysqli_query($conn, "UPDATE cart SET quantity = quantity - 1 WHERE user_id='$user_id' AND product_id='$pid'");
    }else{
        mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id' AND product_id='$pid'");
    }
  }
}

// FETCH CART
$query = "SELECT products.id, products.name, products.price, products.image, cart.quantity 
FROM cart 
JOIN products ON cart.product_id = products.id 
WHERE cart.user_id='$user_id'";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>

<style>
body{
font-family:Arial;
background:#fff0f5;
margin:0;
}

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
}

.cart-box{
width:80%;
margin:30px auto;
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.item{
display:flex;
align-items:center;
justify-content:space-between;
padding:12px;
border-bottom:1px solid #eee;
}

.header-row{
font-weight:bold;
background:#ffe4ec;
}

.product-col{
display:flex;
align-items:center;
gap:10px;
width:35%;
text-align:left;
}

.product-col img{
width:50px;
height:50px;
border-radius:8px;
object-fit:cover;
}

.qty-box{
display:flex;
align-items:center;
gap:10px;
}

.qty-btn{
padding:5px 10px;
background:#ff6f91;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

.total{
margin-top:20px;
font-size:20px;
font-weight:bold;
text-align:right;
}

/* EMPTY CART */
.empty-cart{
text-align:center;
padding:40px;
}

.empty-cart h3{
color:#ff6f91;
}

.shop-btn{
padding:10px 20px;
background:#ff6f91;
color:white;
border:none;
border-radius:20px;
cursor:pointer;
}

.checkout-btn{
margin-top:15px;
padding:12px 25px;
background:#ff6f91;
color:white;
border:none;
border-radius:25px;
cursor:pointer;
font-size:16px;
}

</style>

</head>

<body>

<!-- HEADER -->
<div class="header">
    <a href="javascript:history.back()">← Back</a>
    <h2>Your Cart 🛒</h2>
    <a href="index.php">🏠 Home</a>
</div>

<div class="cart-box">

<?php
$total = 0;

// ✅ CHECK IF CART HAS ITEMS
if(mysqli_num_rows($result) > 0){
?>

<!-- HEADER ROW -->
<div class="item header-row">
    <div class="product-col">Product</div>
    <div>Quantity</div>
    <div>Price</div>
    <div>Total</div>
</div>

<?php
while($row = mysqli_fetch_assoc($result)){
$subtotal = $row['price'] * $row['quantity'];
$total += $subtotal;
?>

<div class="item">

<div class="product-col">
    <img src="<?php echo $row['image']; ?>">
    <span><?php echo $row['name']; ?></span>
</div>

<div class="qty-box">
    <a href="cart.php?dec=<?php echo $row['id']; ?>">
        <button class="qty-btn">-</button>
    </a>

    <span><?php echo $row['quantity']; ?></span>

    <a href="cart.php?inc=<?php echo $row['id']; ?>">
        <button class="qty-btn">+</button>
    </a>
</div>

<div>
₹<?php echo $row['price']; ?>
</div>

<div>
₹<?php echo $subtotal; ?>
</div>

</div>

<?php } ?>

<!-- TOTAL -->
<div class="total">
Total: ₹<?php echo $total; ?>
</div>

<?php } else { ?>

<!-- EMPTY CART -->
<div class="empty-cart">
    <h3>Your cart is empty 😢</h3>
    <p>Add some items to continue shopping!</p>
    <a href="index.php">
        <button class="shop-btn">Go to Menu</button>
    </a>
</div>

<?php } ?>

<a href="checkout.php">
    <button class="checkout-btn">Proceed to Checkout</button>
</a>

</div>

</body>
</html>