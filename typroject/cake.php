<!DOCTYPE html>
<html>
<head>
<title>Cakes</title>
<style>
 /* PAGE BACKGROUND */
.cake-page{
background: linear-gradient(to right, #fff0f5, #ffe4ec);
min-height: 100vh;
font-family: Arial;
}

/* BACK BUTTON */
.back-btn{
position: absolute;
top: 20px;
left: 20px;
text-decoration: none;
background: white;
padding: 8px 15px;
border-radius: 20px;
box-shadow: 0 2px 8px rgba(0,0,0,0.2);
color: black;
font-size: 14px;
transition: 0.3s;
}

.back-btn:hover{
background:#ff6f91;
color:white;
}

/* TITLE */
.title{
text-align:center;
margin-top:60px;
font-size:30px;
color:#ff4d6d;
letter-spacing:1px;
}

/* CONTAINER */
.cake-category-container{
display:flex;
justify-content:center;
gap:40px;
flex-wrap:wrap;
padding:60px;
}

/* CARD */
.cake-item{
text-align:center;
transition:0.4s;
position:relative;
}

/* IMAGE */
.cake-item img{
width:160px;
height:160px;
border-radius:50%;
object-fit:cover;
padding:8px;
background:white;
box-shadow: 0 4px 20px rgba(0,0,0,0.15);
transition:0.4s;
}

/* HOVER EFFECT */
.cake-item:hover img{
transform: scale(1.1);
box-shadow: 0 0 25px #ff6f91, 0 0 50px #ff6f91;
}

/* TEXT */
.cake-item p{
margin-top:12px;
font-weight:bold;
font-size:16px;
color:#333;
}

/* REMOVE LINK STYLE */
.cake-category-container a{
text-decoration:none;
} 
</style>  
</head>

<body class="cake-page">

<!-- BACK BUTTON -->
<a href="index.php" class="back-btn">← Back</a>

<h2 class="title">🍰 Choose Your Sweet Delight</h2>

<div class="cake-category-container">

    <a href="products.php?category=cake&type=cheesecake">
        <div class="cake-item">
            <img src="cheesecake.jpeg">
            <p>Cheesecake</p>
        </div>
    </a>

    <a href="products.php?category=cake&type=cupcake">
        <div class="cake-item">
            <img src="cupcake3.jpeg">
            <p>Cupcakes & Muffins</p>
        </div>
    </a>

    <a href="products.php?category=cake&type=cake">
        <div class="cake-item">
            <img src="cake3.jpeg">
            <p>Cakes</p>
        </div>
    </a>

    <a href="products.php?category=cake&type=pastry">
        <div class="cake-item">
            <img src="pastry.jpeg">
            <p>Brownies & Pasteries</p>
        </div>
    </a>


</div>

</body>
</html>