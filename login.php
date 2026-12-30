<?php
session_start();
include_once "db.php";

$message = "";

/*  SECURITY TOKEN */
if(!isset($_SESSION['token'])){
    $_SESSION['token'] = rand(10000,99999);
}

if(isset($_POST['login'])){

    /* CSRF CHECK */
    if($_POST['token'] != $_SESSION['token']){
        die("Invalid request");
    }

    $email = str_replace("'", "", trim($_POST['email']));
    $password = trim($_POST['password']);

    if($email=="" || $password==""){
        $message = "All fields required";
    }
    else{

    $sql = "SELECT * FROM USERS WHERE EMAIL = :email";
$run = oci_parse($conn,$sql);
oci_bind_by_name($run, ":email", $email);
oci_execute($run);

        $row = oci_fetch_assoc($run);

        if($row){

            if(password_verify($password,$row['PASSWORD'])){

                $_SESSION['user_id'] = $row['USER_ID'];
                $_SESSION['name'] = $row['FULL_NAME'];

                
                $log = fopen("log.txt","a");
                fwrite($log, "LOGIN SUCCESS: ".$email."\n");
                fclose($log);

                header("Location: products.php");
                exit();

            }
            else{

                $message = "Wrong Password";

                $log = fopen("log.txt","a");
                fwrite($log, "LOGIN FAIL (wrong password): ".$email."\n");
                fclose($log);
            }

        }
        else{

            $message = "Email Not Found";

            $log = fopen("log.txt","a");
            fwrite($log, "LOGIN FAIL (no email): ".$email."\n");
            fclose($log);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Midnight Tulip</title>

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

.container{
    height:85vh;
    display:flex;
    justify-content:center;
    align-items:center;
}


.box{
    background:linear-gradient(to right,#52425f,#000000);
    padding:40px;
    width:320px;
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
    border:none;
    cursor:pointer;
}
</style>

</head>
<body>


<div class="navbar">

    <div class="logo">
        <img src="logo.png" alt="logo">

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

<div class="container">

<form class="box" method="POST">

<h2>Login</h2>

<p style="color:white;"><?php echo $message; ?></p>

<!-- CSRF TOKEN -->
<input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>


<a href="register.php" style="color:#f3d7fb; display:block; text-align:center; margin-top:15px;">
    Don't have an account? Register here
</a>

</form>

</div>

</body>
</html>