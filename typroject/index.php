<?php
session_start();
include "config/db.php";

if(isset($_POST['send'])){
  $name=$_POST['name'];
  $email=$_POST['email'];
  $message=$_POST['message'];

  $query="INSERT INTO contact(name,email,message) VALUES ('$name','$email','$message')";

  mysqli_query($conn,$query);

  $_SESSION['contact_success']="Message sent Successfully !";

  header("Location:index.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SweetRush</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<!--show success message-->
<?php if(isset($_SESSION['success'])){ ?>
<div id="successMsg">
<?php echo $_SESSION['success']; ?>
</div>
<?php unset($_SESSION['success']); } ?>


<?php if(isset($_SESSION['contact_success'])){ ?>
<div id="contactMsg" class="success-msg">
  <?php echo $_SESSION['contact_success'];?>
</div>
<?php
unset($_SESSION['contact_success']);}?>

<!-- Navbar -->
<header>
<nav>

<div class="logo" style="display:flex; align-items:center; gap:12px;">
<img src="logo.jpg" style="width:40px; height:40px; object-fit:cover; border-radius:50%;">
<h2 style="white-space:nowrap; font-size:30px; font-weight:bold;">SweetRush - Taste the magic</h2>
</div>

<!-- CENTER: SEARCH BAR -->
<form action="products.php" method="GET" class="search-box">
  <input type="text" name="search" placeholder="Search here..." required>
  <button type="submit"><i class="fa fa-search"></i></button>
</form>

<ul>
<li><a href="login.php">Login</a></li>
<li><a href="register.php">Sign Up</a></li>
<li><a href="admin.php">Admin</a></li>
<li><a href="cart.php">Cart</a></li>
</ul>

</nav>
</header>


<!-- Hero Section with Video -->
<section class="hero">

<video autoplay muted loop class="hero-video">
<source src="7034157-uhd_3840_2160_25fps (1).mp4" type="video/mp4">
</video>

<div class="hero-content">
<h1>Experience a Rush of Sweet Happiness</h1>
<p style="font-size:18px;">Cravings? We've got you</p>
<a href="#menu" class="order-btn">Order Now</a>
</div>

</section>

<!-- Best Selling -->
<section class="products" id="menu">

<h2 class="section-title">Explore Menu</h2>

<div class="product-container">

<div class="card">
<img src="donut.jpeg">
<a href="products.php?
category=donut">
<button class="product-btn">Donuts</button>
</a>
</div>

<div class="card">
<img src="cupcake2.jpeg">
<a href="cake.php?
category=cake">
<button class="product-btn">Cakes</button>
</a>
</div>

<div class="card">
<img src="cookie.jpeg">
<a href="products.php?
category=cookie">
<button class="product-btn">Cookies</button>
</a>
</div>

</div>

</section>

<section class="products">

<div class="product-container">

<div class="card">
<img src="waffle.jpeg">
<a href="products.php?
category=waffle">
<button class="product-btn">Waffles</button>
</a>
</div>

<div class="card">
<img src="cb0.jpeg">
<a href="products.php?
category=chocolate">
<button class="product-btn">Chocolate Bowls</button>
</a>
</div>

<div class="card">
<img src="crosso.jpeg">
<a href="products.php?
category=croissant">
<button class="product-btn">Croissants</button>
</a>
</div>

</div>

</section>

<!-- About Section -->
<section class="about" id="about">

<h2>About Us</h2>

<p>
Welcome to SweetRush - your go-to destination for delicious treats! At SweetRush, We believe every cravings deserve something special, so we bring you a wide variety of handcrafted delights.   
We create fresh, soft and delicious delights every day using premium ingredients.
</p>
<p>
Our mission is to deliver happiness with every bite and to satisfy your taste. 
</p>
<p>
Our passion for baking and commitment to quality ensures that every bite is fresh, flavoured and unforgettable. We aim to make your moments sweeter.
</p>

</section>

<section class="contact-section">

<div class="contact-container">

   <div class="map">

      <iframe src="https://maps.google.com/maps?q=Pune%20Marashtra&z=14&output=embed" frameborder="0" allowfullscreen="">
      </iframe>
   </div>

<!-- Contact Form -->
    <div class="contact-form" id="contact">
      <h2 style="color:black;">Get In Touch</h2>
      <form method="POST">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" placeholder="Your Message" required></textarea>
      <button name="send">Send</button>
    </div>

</div>

</section>

<!-- Footer -->
<footer class="footer">
  <div class="footer-container">

    <div class="links">
      <h2>Quick Links</h2>
      <a href="index.php">Home</a></li>|
      <a href="index.php#about">About Us</a></li>|
      <a href="#">Our Services</a></li>|
      <a href="index.php#contact">Contact Us</a></li>|
      <a href="t&c.html">Terms & Conditions</a></li>
    </div>

    <div class="footer-col">
      <p>📍 Pune</p>
      <p>📞 +91 7038212143</p>
      <p>✉ sweetrush@gmail.com</p>
    </div>
  </div>

 <div class="codetheworld-io">

      <a href="#" style="--color: #00b167">

         <i class="fa-brands fa-whatsapp"></i>

      </a>

      <a href="#" style="--color: #E1306C">

         <i class="fa-brands fa-instagram"></i>

      </a>

      <a href="#" style="--color: #4267B2">

        <i class="fa-brands fa-facebook-f"></i>

      </a>
</div><br>

<p>© 2026 SweetRush | All Rights Reserved</p>
</footer>

<script>
setTimeout(function(){
var msg = document.getElementById("successMsg");
if(msg){
msg.style.display = "none";
      }
}, 3000); 

window.onload = function(){
setTimeout(function(){
var msg = document.getElementById("contactMsg");
if(msg){
msg.style.opacity = "0";
setTimeout(function(){
msg.style.display="none";
},500);
}
}, 3000); 
};

</script>

</body>
</html>