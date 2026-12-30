<?php
session_start();
include_once "db.php";

$message = "";

if(!isset($_SESSION['token'])){
    $_SESSION['token'] = rand(10000,99999);
}

if(isset($_POST['register'])){

    if($_POST['token'] != $_SESSION['token']){
        die("Invalid request");
    }

    $fullname = str_replace("'", "", trim($_POST['fullname']));
    $email = str_replace("'", "", trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    if($fullname=="" || $email=="" || $password=="" || $confirm==""){
        $message = "All fields required";
    }
    elseif($password != $confirm){
        $message = "Passwords do not match";
    }
    else{

        $check = "SELECT * FROM USERS WHERE EMAIL='$email'";
        $run_check = oci_parse($conn,$check);
        oci_execute($run_check);

        if(oci_fetch($run_check)){
            $message = "Email already exists";
        }
        else{

            $hash = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO USERS(FULL_NAME,EMAIL,PASSWORD)
VALUES(:fullname, :email, :password)";

$run = oci_parse($conn,$sql);

oci_bind_by_name($run, ":fullname", $fullname);
oci_bind_by_name($run, ":email", $email);
oci_bind_by_name($run, ":password", $hash);

oci_execute($run);



            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Midnight Tulip</title>

<style>

/* YOUR ORIGINAL CSS (UNCHANGED) */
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
.container{
    height:85vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.box{
    background:linear-gradient(to right,#52425f,#000000);
    padding:40px;
    width:340px;
    border-radius:10px;
}
input{
    width:100%;
    padding:12px;
    margin:10px 0;
}
button{
    width:100%;
    padding:12px;
    background:#52425f;
    color:#f3d7fb;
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
        <a href="login.php">Login</a>
    </div>

</div>

<div class="container">

<form class="box" method="POST">
<input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
<h2>Create Account</h2>

<p style="color:white;"><?php echo $message; ?></p>

<input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

<input type="text" name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<input type="password" name="confirm" placeholder="Confirm Password" required>

<button type="submit" name="register">Register</button>

</form>

</div>

</body>
</html>