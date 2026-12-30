<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Midnight Tulip- Home</title>

<style>
body{margin:0;font-family:Arial;background:#f4f4f4;}

.navbar{
 background:linear-gradient(to right,#52425f,#000000);
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:10px 30px;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    color:#f3d7fb;
}

.logo img{
    width:80px;
    height:80px;

}

.navbar a{
    color:#f3d7fb;
    text-decoration:none;
    margin:0 10px;
}

.hero{
    height:90vh;
    background:linear-gradient(to right,#9380a0,#38274a);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    color:#f3d7fb;
    text-align:center;
    text-shadow: 2px 2px 6px #3a2d41;
}

button{
    padding:12px 20px;
    border:none;
    background:#222;
    color:#f3d7fb;
    cursor:pointer;
}
.title {
  color:#e8cfef;
  text-shadow: 2px 2px 6px #986cad;
}
.pp {
  color:#342d37;
  text-shadow: 2px 2px 6px #ca9fe0;
}
</style>

</head>
<body>

<div class="navbar">

    <div class="logo">
        <img src="logo.png">
        <h2 class="title">Midnight Tulip</h2>
    </div>

    <div>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>

        <?php
        if(isset($_SESSION['user_id'])){
            echo "<a href='logout.php'>Logout</a>";
        }else{
            echo "<a href='login.php'>Login</a>";
        }
        ?>

    </div>

</div>

<div class="hero">
    <h1 class="pp">Midnight Tulip</h1>
<p>Modern fashion with a midnight touch</p>
    <a href="products.php"><button>Shop Now</button></a>
</div>

</body>
</html>