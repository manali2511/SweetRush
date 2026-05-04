<?php
session_start();
include "config/db.php";

if(isset($_POST['register']))
{
$username=isset($_POST['username']) ? $_POST['username'] : "";
$email=$_POST['email'];
$password=md5($_POST['password']);

//check if username already exists
$check_username = "SELECT * FROM users WHERE username='$username'";
$result_username = mysqli_query($conn, $check_username);

//check if email exists
$check_email = "SELECT * FROM users WHERE email='$email'";
$result_email = mysqli_query($conn, $check_email);

if(mysqli_num_rows($result_username)>0){
    $error="Username already exists !";
}
else if(mysqli_num_rows($result_email)>0){
    $error="Email already exists !";
}
else{
$query="INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')";

mysqli_query($conn,$query);

//store msg in session
$_SESSION['register_msg']="Registration successful ! Please login.";
//redirect to login page
header("Location:login.php");
exit();
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - Donut Shop</title>
<link rel="stylesheet" href="style1.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<div class="login-container">

<div class="login-box">

<h2 style="display:flex; align-items:center; justify-content:center; gap:10px; "><img src="logo.jpg" style="width:40px; height:40px; object-fit:cover; border-radius:50%;"> Create Account</h2>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<?php if(isset($msg)){ ?>
<p class="success"><?php echo $msg; ?></p>
<?php } ?>

<form method="POST" onsubmit="return validatePassword()">

<input type="text" name="username" placeholder="Username" required>

<input type="email" id="email" name="email" placeholder="Email" required>

<div class="password-field">
<input type="password"  id="password" name="password" placeholder="Password" minlength="6" required>
<i class="fa fa-eye-slash" id="togglePassword"></i>
</div>
<p id="passError" class="error"></p>

<button name="register">Register</button>

</form>

<p class="register-link">
Already have an account? <a href="login.php">Login</a>
</p>

</div>

</div>

<script>

// Toggle password visibility
const toggle = document.getElementById("togglePassword");
const password = document.getElementById("password");

if(toggle && password){
toggle.addEventListener("click", function(){

const isPassword = password.type === "password";

// change type
password.type = isPassword ? "text" : "password";

// change icon
this.classList.toggle("fa-eye");
this.classList.toggle("fa-eye-slash");

});
}

// Password validation
function validatePassword(){
let pass = password.value;
let error = document.getElementById("passError");


if(pass.length<6){
error.innerHTML = "Password must be atleast 6 characters";
return false;
}

error.innerHTML = "";
return true;
}

</script>

</body>
</html>