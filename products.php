<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include_once "db.php";

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(!isset($_SESSION['token'])){
    $_SESSION['token'] = rand(10000,99999);
}

$message = "";

if(isset($_POST['addcart'])){

    if($_POST['token'] != $_SESSION['token']){
        die("Invalid request");
    }

    $name = str_replace("'", "", $_POST['product_name']);
    $price = $_POST['price'];
    $image = $_POST['image'];

    $found = false;

    for($i=0; $i<count($_SESSION['cart']); $i++){

        if(strtolower(trim($_SESSION['cart'][$i]['name'])) == strtolower(trim($name))){

            if(!isset($_SESSION['cart'][$i]['quantity'])){
                $_SESSION['cart'][$i]['quantity'] = 1;
            }

            $_SESSION['cart'][$i]['quantity'] += 1;
            $found = true;
            break;
        }
    }

    if(!$found){
        $_SESSION['cart'][] = [
            "name"=>$name,
            "price"=>$price,
            "image"=>$image,
            "quantity"=>1
        ];
    }

    $message = "Added Successfully";

    $log = fopen("log.txt","a");
    fwrite($log,"ADD TO CART: ".$name."\n");
    fclose($log);
}

// Product catalog (matches your 6 cards)
$allProducts = [
    ["name" => "Moonlit Petal",  "price" => 250, "image" => "1.png"],
    ["name" => "Midnight Bloom", "price" => 150, "image" => "2.png"],
    ["name" => "Dreamy Tulip",   "price" => 120, "image" => "3.png"],
    ["name" => "Velvet Tulip",   "price" => 90,  "image" => "4.png"],
    ["name" => "Soft Blossom",   "price" => 105, "image" => "5.png"],
    ["name" => "Tulip Kiss",     "price" => 110, "image" => "6.png"]
];

$displayedProducts = $allProducts;
$searchMessage = "";

if(isset($_GET['search'])){
    $keyword = $_GET['keyword'] ?? '';
    $minPrice = $_GET['minPrice'] ?? '0';
    $maxPrice = $_GET['maxPrice'] ?? '500';

    // Automatically pick backend.exe on Windows (quoted for spaces in path) or ./backend on Mac/Linux
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $exe = '"' . __DIR__ . '\\backend.exe"';
    } else {
        $exe = escapeshellarg(__DIR__ . '/backend');
    }

    $cmd = $exe . ' search '
         . escapeshellarg($keyword) . ' '
         . escapeshellarg($minPrice) . ' '
         . escapeshellarg($maxPrice) . ' 2>&1';

    $output = trim((string)shell_exec($cmd));

    if($output === "Invalid price range" || $output === "No results found"){
        $searchMessage = $output;
        $displayedProducts = [];
    } elseif($output !== ""){
        $matchedNames = array_map('trim', explode("\n", $output));
        $displayedProducts = array_filter($allProducts, function($p) use ($matchedNames){
            return in_array($p['name'], $matchedNames);
        });
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products - Midnight Tulip</title>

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

.message{
    text-align:center;
    color:#f3d7fb;
    margin-top:-10px;
}

.search-bar{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
    margin-bottom:20px;
}

.search-bar label{
    color:#f3d7fb;
    display:flex;
    align-items:center;
    gap:6px;
}

.search-bar input{
    padding:10px;
    border-radius:8px;
    border:none;
    width:150px;
}

.search-bar button{
    width:auto;
    padding:10px 20px;
}

.container{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:25px;
    padding:20px;
}

.card{
    width:220px;
    background:linear-gradient(to bottom,#52425f,#000000);
    border-radius:12px;
    text-align:center;
    color:#f3d7fb;
    padding-bottom:10px;
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

button{
    width:80%;
    padding:10px;
    background:#52425f;
    color:#f3d7fb;
    border:none;
    cursor:pointer;
    border-radius:10px;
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

<h1 class="title">Our Collection</h1>

<form class="search-bar" method="GET" action="products.php">
    <label>Keyword:
        <input type="text" name="keyword" placeholder="e.g. Tulip" value="<?php echo htmlspecialchars($_GET['keyword'] ?? ''); ?>">
    </label>
    <label>Min Price ($):
        <input type="number" step="any" name="minPrice" value="<?php echo htmlspecialchars($_GET['minPrice'] ?? '0'); ?>">
    </label>
    <label>Max Price ($):
        <input type="number" step="any" name="maxPrice" value="<?php echo htmlspecialchars($_GET['maxPrice'] ?? '500'); ?>">
    </label>
    <button type="submit" name="search" value="1">Search</button>
    <a href="products.php" style="color:#f3d7fb; text-decoration:none;">Reset</a>
</form>

<p id="msg" class="message">
    <?php echo $message; ?>
</p>

<?php if($searchMessage !== ""): ?>
    <p class="message"><?php echo htmlspecialchars($searchMessage); ?></p>
<?php endif; ?>

<div class="container">

<?php foreach($displayedProducts as $product): ?>
<div class="card">
    <img src="<?php echo htmlspecialchars($product['image']); ?>">
    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
    <p>$<?php echo htmlspecialchars($product['price']); ?></p>

    <form method="POST" action="products.php">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
        <input type="hidden" name="price" value="<?php echo htmlspecialchars($product['price']); ?>">
        <input type="hidden" name="image" value="<?php echo htmlspecialchars($product['image']); ?>">
        <button type="submit" name="addcart">Add to Cart</button>
    </form>
</div>
<?php endforeach; ?>

</div>

<script>
setTimeout(function(){
    var m = document.getElementById("msg");
    if(m) m.style.display = "none";
}, 2000);
</script>

</body>
</html>