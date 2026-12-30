<?php
session_start();
include_once "db.php";
$total = 0;

/* CALCULATE TOTAL */
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){
        $qty = isset($item['quantity']) ? $item['quantity'] : 1;
     

        $total += $item['price'] * $qty;
    }
}
if($total <= 0){
    header("Location: cart.php");
    exit();
}

$message = "";

/* CSRF TOKEN */
if(!isset($_SESSION['token'])){
    $_SESSION['token'] = rand(10000,99999);
    
}

/* ORDER PROCESS */
if(isset($_POST['order'])){

    /* CSRF CHECK */
    if($_POST['token'] != $_SESSION['token']){
        die("Invalid request");
    }

    /* INPUT CLEANING */
    $name = str_replace("'", "", $_POST['fullname']);
    $email = str_replace("'", "", $_POST['email']);
    $address = str_replace("'", "", $_POST['address']);
    $phone = str_replace("'", "", $_POST['phone']);

    $user_id = $_SESSION['user_id'];
if($name=="" || $email=="" || $address=="" || $phone==""){
    $message = "All fields are required";
}
else{
  
    $sql = "INSERT INTO ORDERS(USER_ID,FULL_NAME,EMAIL,ADDRESS,PHONE,TOTAL)
            VALUES('$user_id','$name','$email','$address','$phone','$total')";

    $run = oci_parse($conn,$sql);
    oci_execute($run);
/* CLEAR CART */
        $_SESSION['cart'] = [];

    $message = "Order Placed Successfully";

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
    background:linear-gradient(to right,#29212f,#52425f);
    color:white;
}

.container{
    width:400px;
    margin:auto;
    padding:20px;
    background:#00000055;
}

input,button{
    width:100%;
    padding:10px;
    margin:10px 0;
}
</style>

</head>
<body>

<div class="container">

<h2>Checkout</h2>

<p><?php echo $message; ?></p>

<form method="POST">
<input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

<input name="fullname" placeholder="Full Name">
<input name="email" placeholder="Email">
<input name="address" placeholder="Address">
<input name="phone" placeholder="Phone">

<h3>Total: $<?php echo $total; ?></h3>

<button name="order">Place Order</button>
<a href="cart.php" style="display:block; text-align:center; margin-top:10px; color:white; text-decoration:none; background:#52425f; padding:10px;">
    Cancel </a>
</form>

</div>

</body>
</html>