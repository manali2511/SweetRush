<?php
session_start();
include "config/db.php";

// 🚫 LOGIN CHECK
if(empty($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// GET TOTAL
$query = "SELECT products.price, cart.quantity 
FROM cart 
JOIN products ON cart.product_id = products.id 
WHERE cart.user_id='$user_id'";

$result = mysqli_query($conn,$query);

$total = 0;

while($row = mysqli_fetch_assoc($result)){
    $total += $row['price'] * $row['quantity'];
}

// PLACE ORDER
if(isset($_POST['place_order'])){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];
    $payment = $_POST['payment'];

    // ✅ VALIDATION
    if(!preg_match('/^[0-9]{10}$/', $phone)){
        echo "<script>alert('Phone must be 10 digits');</script>";
    }
    elseif(!preg_match('/^[0-9]{6}$/', $pincode)){
        echo "<script>alert('Pincode must be 6 digits');</script>";
    }
    else{

        // ✅ UNIQUE ORDER ID
        $order_group = "ORD" . strtoupper(uniqid());

        // GET CART ITEMS
        $cart_query = "SELECT * FROM cart WHERE user_id='$user_id'";
        $cart_result = mysqli_query($conn, $cart_query);

        while($cart = mysqli_fetch_assoc($cart_result)){

            $pid = $cart['product_id'];
            $qty = $cart['quantity'];

            // get product price
            $p = mysqli_query($conn, "SELECT price FROM products WHERE id='$pid'");
            $p_data = mysqli_fetch_assoc($p);
            $price = $p_data['price'];

            // INSERT INTO ORDERS TABLE
            mysqli_query($conn, "INSERT INTO orders
            (user_id, order_group, name, phone, address, pincode, payment, product_id, quantity, price, total)
            VALUES
            ('$user_id','$order_group','$name','$phone','$address','$pincode','$payment','$pid','$qty','$price','$total')");
        }

        // CLEAR CART
        mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");

        $_SESSION['order_msg'] = "Order placed successfully! 🎉 Order ID: $order_group";
        header("Location: order_success.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<style>
body{
font-family:Arial;
background:#fff0f5;
margin:0;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
width:90%;
max-width:400px;
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
text-align:center;
color:#ff6f91;
}

input, textarea, select{
width:100%;
padding:10px;
margin-top:10px;
border-radius:8px;
border:1px solid #ccc;
box-sizing:border-box;
}

input:focus, textarea:focus, select:focus{
outline:none;
border-color:#ff6f91;
}

button{
width:100%;
padding:12px;
margin-top:15px;
background:#ff6f91;
color:white;
border:none;
border-radius:20px;
cursor:pointer;
font-size:16px;
}

.total{
margin-top:10px;
font-weight:bold;
text-align:center;
}
</style>

<script>
function validateForm(){

    var phone = document.forms["checkoutForm"]["phone"].value;
    var pincode = document.forms["checkoutForm"]["pincode"].value;

    if(!/^[0-9]{10}$/.test(phone)){
        alert("Phone must be 10 digits");
        return false;
    }

    if(!/^[0-9]{6}$/.test(pincode)){
        alert("Pincode must be 6 digits");
        return false;
    }

    return true;
}
</script>

</head>

<body>

<div class="box">

<h2>Checkout 🧾</h2>

<div class="total">
Total Amount: ₹<?php echo $total; ?>
</div>

<form method="POST" name="checkoutForm" onsubmit="return validateForm()">

<input type="text" name="name" placeholder="Full Name" required>

<input type="text" name="phone" placeholder="Phone Number" maxlength="10"
oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>

<textarea name="address" placeholder="Full Address" required></textarea>

<input type="text" name="pincode" placeholder="Pincode" maxlength="6"
oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>

<select name="payment" required>
<option value="">Select Payment Method</option>
<option value="COD">Cash on Delivery</option>
</select>

<button name="place_order">Place Order</button>

</form>

</div>

</body>
</html>