<?php
session_start();
include "config/db.php";

if(isset($_POST['login']))
{
$email=$_POST['email'];
$password=md5($_POST['password']);

$query="SELECT * FROM users WHERE email='$email' AND password='$password'";
$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
$user=mysqli_fetch_assoc($result);
$_SESSION['user_id']=$user['id'];
$_SESSION['success']="Login Succesful !";
header("Location:index.php");
exit();
}
else{
$error="Invalid Email or Password";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Donut Shop</title>
<link rel="stylesheet" href="style1.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>



<div class="login-container">

<div class="login-box">

<h2 style="display:flex; align-items:center; justify-content:center; gap:10px; "><img src="logo.jpg" style="width:40px; height:40px; object-fit:cover; border-radius:50%;">Welcome Back</h2>

<?php if(isset($_SESSION['register_msg'])){ ?>
<div id="successMsg" style="
background:#d4edda;
padding:10px;
text-align:center;
color:green;
margin-bottom:10px;
">
<?php echo $_SESSION['register_msg']; ?>
</div>

<?php unset($_SESSION['register_msg']); } ?>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST" onsubmit="return validatePassword()">

<input type="email" id="email" name="email" placeholder="Email" required>

<!-- Password Field -->
<div class="password-field">
<input type="password" id="password" name="password" placeholder="Password" minlength="6" required>
<i class="fa fa-eye-slash" id="togglePassword"></i>
</div>

<p id="passError" class="error"></p>

<button name="login">Login</button>

</form>

<p class="register-link">
Don't have an account? <a href="register.php">Register</a>
</p>

<p style="margin-top:10px;">
<a href="forgot_password.php">Forgot Password?</a>
</p>

</div>

</div>

<script>

window.onload=function(){
setTimeout(function(){
var msg = document.getElementById("successMsg");
if(msg){
msg.style.display = "none";
}
}, 3000);
};

// Toggle password visibility
const toggle = document.getElementById("togglePassword");
const password = document.getElementById("password");

toggle.addEventListener("click", function(){

const isPassword = password.type === "password";

// change type
password.type = isPassword ? "text" : "password";

// change icon
this.classList.toggle("fa-eye");
this.classList.toggle("fa-eye-slash");

});

// Password validation
function validatePassword(){
let email = document.getElementById("email").value;
let pass = password.value;
let error = document.getElementById("passError");

//empty check
if(email === "" || pass === ""){
    error.innerHTML = "Please fill all fields";
    return false;
}

//password length check
if(pass.length<6){
error.innerHTML = "Password must be atleast 6 characters";
return false;
}

//clear error
error.innerHTML = "";
return true;
}

</script>

</body>
</html>