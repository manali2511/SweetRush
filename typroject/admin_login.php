<?php
session_start();
include "config/db.php";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

if($username == "admin" && $password == "1234"){
    
    $_SESSION['admin'] = true;
    header("Location: admin.php");
    exit();

}else{
    echo "<script>alert('Invalid Login');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body{
margin:0;
font-family:Arial;
background:linear-gradient(to right, #fbc2eb, #fcd5ce);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* BOX */
.box{
background:white;
padding:40px;
width:90%;
max-width:350px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
text-align:center;
}

/* LOGO + TITLE */
.logo{
display:flex;
align-items:center;
justify-content:center;
gap:10px;
margin-bottom:15px;
}

.logo img{
width:40px;
height:40px;
border-radius:50%;
object-fit:cover;
}

.logo h2{
margin:0;
color:#ff6f91;
}

/* INPUT */
input{
width:100%;
padding:10px;
margin:10px 0;
border-radius:8px;
border:1px solid #ccc;
box-sizing:border-box;
}

/* PASSWORD BOX */
.password-box{
position:relative;
}

.password-box input{
padding-right:35px;
}

/* EYE ICON */
.eye{
position:absolute;
right:10px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
color:#555;
}

/* BUTTON */
button{
width:100%;
padding:10px;
background:#ff6f91;
color:white;
border:none;
border-radius:20px;
cursor:pointer;
margin-top:10px;
}

button:hover{
background:#ff3f6c;
}

</style>

</head>

<body>

<div class="box">

<!-- ✅ LOGO + TITLE -->
<div class="logo">
<img src="logo.jpg" alt="logo">
<h2>Admin Login</h2>
</div>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<div class="password-box">
<input type="password" id="password" name="password" placeholder="Password" required>
<span class="eye" onclick="togglePassword(this)">
<i class="fa fa-eye-slash"></i>
</span>
</div>

<button name="login">Login</button>

</form>

</div>

<!-- JS -->
<script>

function togglePassword(el){

    var pass = document.getElementById("password");
    var icon = el.querySelector("i");

    if(pass.type === "password"){
        // SHOW password
        pass.type = "text";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }else{
        // HIDE password
        pass.type = "password";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }
}

</script>



</body>
</html>