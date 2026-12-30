<?php
session_start();

$message = "";

if(isset($_POST['change_role'])){
    $adminId = trim($_POST['admin_id'] ?? '');
    $targetUserId = trim($_POST['target_user_id'] ?? '');
    $newRole = trim($_POST['new_role'] ?? '');

    // Automatically pick backend.exe on Windows (quoted for spaces in path) or ./backend on Mac/Linux
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $exe = '"' . __DIR__ . '\\backend.exe"';
    } else {
        $exe = escapeshellarg(__DIR__ . '/backend');
    }

    $cmd = $exe . ' role '
         . escapeshellarg($adminId) . ' '
         . escapeshellarg($targetUserId) . ' '
         . escapeshellarg($newRole) . ' 2>&1';

    $output = trim((string)shell_exec($cmd));
    $message = $output !== "" ? $output : "Error running backend";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Midnight Tulip</title>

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
    color:#f3d7fb;
}

input, select{
    width:100%;
    padding:12px;
    margin:10px 0;
    box-sizing:border-box;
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
        <a href="admin.php">Admin</a>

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

<h2>Manage User Role</h2>

<p style="color:white;"><?php echo htmlspecialchars($message); ?></p>

<input type="number" name="admin_id" placeholder="Admin ID (e.g. 9)" required>
<input type="number" name="target_user_id" placeholder="Target User ID (e.g. 4)" required>
<select name="new_role" required>
    <option value="Customer">Customer</option>
    <option value="Shop Owner">Shop Owner</option>
    <option value="Admin">Admin</option>
    <option value="person">person (invalid test)</option>
</select>

<button type="submit" name="change_role">Update Role</button>

</form>

</div>

</body>
</html>