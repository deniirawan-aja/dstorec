<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>D.STOREC</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="loader"></div>

<!-- NAVBAR -->
<header>
<nav class="navbar">

<div class="logo-bar"></div>

<ul class="menu">
<li><a href="#home">Home</a></li>
<li><a href="#about">About</a></li>
<li><a href="#product">Product</a></li>
</ul>

<div class="right-nav">
<a href="#" id="openLogin">Login</a>
<a href="logout.php">Logout</a>
</div>

<!-- ICON KERANJANG -->
<div class="right-nav">

<div class="cart" onclick="toggleCart()">
🛒
<span id="cartCount">0</span>
</div>

</div>

</nav>
</header>


<!-- HERO -->
<section class="hero" id="home">

<div class="left">
<h1>D.<br>STOREC</h1>

<p>
Toko Laptop online terpercaya dan 100% garansi
</p>

<div class="social">
<a href="https://www.instagram.com/d.storec?igsh=MWliejFsd3hndGQ0dg%3D%3D&utm_source=qr" target="_blank">
<i class="fa-brands fa-instagram"></i>
</a>

<a href="https://wa.me/6282180834564" target="_blank">
<i class="fa-brands fa-whatsapp"></i>
</a>
</div>

<button class="main-btn">
Home
</button>

</div>


<div class="right">
<img src="img/victus.jpg" class="hero-img">
</div>



</section>


<!-- ABOUT -->
<section id="about" class="about">

<div class="about-box">

<div class="about-text">

<h2>ABOUT</h2>

<p>
D.storec adalah toko penjualan laptop yang menyediakan berbagai jenis laptop berkualitas untuk kebutuhan pendidikan, pekerjaan, bisnis hingga gaming.
</p>

<p>
Kami menghadirkan Asus, Acer, Lenovo, HP, Dell hingga Apple dengan harga kompetitif dan kualitas terjamin.
</p>

</div>


<div class="phone">
<img src="img/ss instargram.png">
</div>

</div>

</section>



<!-- PRODUCT -->
<section id="product" class="products">

<h2>PRODUCT</h2>

<div class="product-grid">

<div class="card">
<img src="img/victus.jpg">
<h3>HP Victus Gaming</h3>
<button onclick="addToCart('HP Victus Gaming', 15000000)">Shop Now</button>
</div>

<div class="card">
<img src="img/maccbook m2.jpg">
<h3>Macbook Air M2 Blue</h3>
<button onclick="addToCart('Macbook Air M2 Blue', 20000000)">Shop Now</button>
</div>

<div class="card">
<img src="img/macbook 2019.jpg">
<h3>Macbook Pro 2019</h3>
<button onclick="addToCart('Macbook Pro 2019', 25000000)">Shop Now</button>
</div>

<div class="card">
<img src="img/asusvivobook 16.jpg">
<h3>Asus Vivobook</h3>
<button onclick="addToCart('Asus Vivobook', 12000000)">Shop Now</button>
</div>

</div>

</section>

<!-- PRODUCT -->
<section id="product" class="products">

<h2></h2>

<div class="product-grid">

<div class="card">
<img src="img/asus tuf 15.jpg">
<h3>Asus TUF 15      </h3>
<button onclick="addToCart('Asus TUF 15', 11000000)">Shop Now</button>
</div>

<div class="card">
<img src="img/HP EliteBook x360 1030 G8.jpg">
<h3>HP EliteBook x360 1030 G8</h3>
<button onclick="addToCart('HP EliteBook x360 1030 G8', 8000000)">Shop Now</button>
</div>

<div class="card">
<img src="img/thinkpad t480s.jpg">
<h3>ThinkPad T480s      </h3>
<button onclick="addToCart('ThinkPad T480s', 7000000)">Shop Now</button>
</div>

<div class="card">
<img src="img/Dell latitude 7420.jpg">
<h3>Dell Latitude 7420    </h3>
<button onclick="addToCart('Dell Latitude 7420', 6000000)">Shop Now</button>
</div>

</div>

</section>


<div id="cartSidebar" class="cart-sidebar">

<div class="cart-header">
<h2>Keranjang</h2>
<span onclick="toggleCart()">✖</span>
</div>

<div id="cartItems"></div>

<div class="cart-footer">
<h3>Total :
Rp <span id="cartTotal">0</span>
</h3>

<button class="checkout">
Checkout
</button>

</div>

</div> <!-- PENUTUP cartSidebar WAJIB -->


<!-- LOGIN POPUP -->
<!-- <div class="login-modal" id="loginBox">
  <div class="login-form">
    <span id="closeLogin">&times;</span>
    <h2>Login</h2>

    <form action="login.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>

      <a href="#">Forgot Password?</a>

      <button type="submit" name="login">Login</button>
    </form>

  </div>
</div> -->




<script src="script.js"></script>

</body>
</html>