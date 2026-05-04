<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Success</title>

<style>
body{
margin:0;
font-family:Arial;
background:#fff0f5;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
background:white;
padding:40px 30px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
text-align:center;
width:90%;
max-width:400px;
animation:fadeIn 0.5s ease-in-out;
}

/* TICK CIRCLE */
.tick{
width:80px;
height:80px;
background:#4CAF50;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
margin:0 auto 20px;
font-size:40px;
color:white;
}

/* TEXT */
h2{
color:#4CAF50;
margin-bottom:10px;
}

p{
color:#555;
}

/* BUTTON */
.btn{
margin-top:20px;
padding:12px 25px;
background:#ff6f91;
color:white;
border:none;
border-radius:25px;
cursor:pointer;
font-size:16px;
transition:0.3s;
}

.btn:hover{
background:#ff3f6c;
}

/* ANIMATION */
@keyframes fadeIn{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}
</style>

</head>

<body>

<div class="box">

<!-- ✅ TICK -->
<div class="tick">✔</div>

<!-- ✅ MESSAGE -->
<h2>Order Placed Successfully!</h2>

<p>
<?php 
if(isset($_SESSION['order_msg'])){
    echo $_SESSION['order_msg']; // shows Order ID also
    unset($_SESSION['order_msg']);
}
?>
</p>

<!-- ✅ BUTTON -->
<a href="index.php">
<button class="btn">Back to Home 🏠</button>
</a>

</div>

</body>
</html>