<?php
session_start();

/* CART INIT */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = array();
}

/* ADD PRODUCT */
if(isset($_POST['addcart'])){

    $name = trim($_POST['product_name']);
    $price = trim($_POST['price']);
    $image = trim($_POST['image']);

    if($name != "" && $price != "" && $image != ""){

        $price = (int)$price;

        $found = false;

        for($i = 0; $i < count($_SESSION['cart']); $i++){

            if($_SESSION['cart'][$i]['name'] == $name){

                /* FIX: ALWAYS USE quantity */
                if(!isset($_SESSION['cart'][$i]['quantity'])){
                    $_SESSION['cart'][$i]['quantity'] = 1;
                }

                $_SESSION['cart'][$i]['quantity']++;
                $found = true;
                break;
            }
        }

        if(!$found){
            $_SESSION['cart'][] = array(
                "name" => $name,
                "price" => $price,
                "image" => $image,
                "quantity" => 1
            );
        }
    }
}

/* INCREASE QUANTITY */
if(isset($_GET['plus'])){
    $i = (int)$_GET['plus'];

    if(isset($_SESSION['cart'][$i])){

        if(!isset($_SESSION['cart'][$i]['quantity'])){
            $_SESSION['cart'][$i]['quantity'] = 1;
        }

        $_SESSION['cart'][$i]['quantity']++;
    }
}

/* DECREASE QUANTITY */
if(isset($_GET['minus'])){
    $i = (int)$_GET['minus'];

    if(isset($_SESSION['cart'][$i])){

        if(!isset($_SESSION['cart'][$i]['quantity'])){
            $_SESSION['cart'][$i]['quantity'] = 1;
        }

        $_SESSION['cart'][$i]['quantity']--;

        if($_SESSION['cart'][$i]['quantity'] <= 0){
            unset($_SESSION['cart'][$i]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }
}

/* REMOVE ITEM */
if(isset($_GET['remove'])){
    $i = (int)$_GET['remove'];

    if(isset($_SESSION['cart'][$i])){
        unset($_SESSION['cart'][$i]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

/* TOTAL */
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cart - Midnight Tulip</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(to right,#29212f,#52425f);
}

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

.title{
    text-align:center;
    color:#f3d7fb;
    margin:30px 0;
}

.container{
    width:90%;
    margin:auto;
    background:rgba(0,0,0,0.3);
    padding:20px;
    border-radius:10px;
    box-shadow:0 10px 20px rgba(0,0,0,0.4);
}

table{
    width:100%;
    border-collapse:collapse;
    color:#f3d7fb;
}

th, td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #52425f;
}

th{
    background:rgba(82,66,95,0.6);
}

.product-img{
    width:70px;
    height:70px;
    border-radius:10px;
    object-fit:cover;
}

button, a.btn{
    padding:6px 12px;
    background:#52425f;
    color:#f3d7fb;
    border:none;
    border-radius:15px;
    text-decoration:none;
}

button:hover, a.btn:hover{
    background:#38274a;
}

.total{
    text-align:right;
    margin-top:20px;
    color:#f3d7fb;
    font-size:20px;
}

.qty a{
    color:#f3d7fb;
    text-decoration:none;
    padding:5px 10px;
    background:#222;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="navbar">

    <div class="logo">
        <img src="logo.png">
        <h2>Midnight Tulip</h2>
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

<h1 class="title">Your Cart</h1>

<div class="container">

<table>

<tr>
    <th>Product</th>
    <th>Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php if(count($_SESSION['cart']) > 0): ?>

<?php foreach($_SESSION['cart'] as $key => $item): ?>

<?php
$qty = isset($item['quantity']) ? $item['quantity'] : 1;
$item_total = $item['price'] * $qty;
$total += $item_total;
?>

<tr>

<td>
<img class="product-img" src="<?php echo $item['image']; ?>">
</td>

<td><?php echo $item['name']; ?></td>

<td>$<?php echo $item['price']; ?></td>

<td class="qty">

<a href="cart.php?minus=<?php echo $key; ?>">-</a>

<?php echo $qty; ?>

<a href="cart.php?plus=<?php echo $key; ?>">+</a>

</td>

<td>$<?php echo $item_total; ?></td>

<td>
<a class="btn" href="cart.php?remove=<?php echo $key; ?>">Remove</a>
</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="6">Cart is empty</td>
</tr>

<?php endif; ?>

</table>

<div class="total">
Total: $<?php echo $total; ?>
</div>

<a href="checkout.php" class="btn" style="float:right;margin-top:10px;">
Proceed to Checkout
</a>

</div>

</body>
</html>