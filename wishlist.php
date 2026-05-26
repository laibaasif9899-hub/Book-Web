<?php
session_start();
include 'config.php';

// Dark/Light Mode Toggle
if(isset($_GET['theme'])) {
    $_SESSION['theme'] = $_GET['theme'];
}

$current_theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'light';

// Wishlist Add/Remove
if(isset($_GET['wishlist_action']) && isset($_GET['product_id'])) {
    if(!isset($_SESSION['user_id'])) {
        header("Location: signin.php");
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $product_id = (int)$_GET['product_id'];
    $action = $_GET['wishlist_action'];
    
    if($action == 'add') {
        $check = mysqli_query($con, "SELECT * FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");
        if(mysqli_num_rows($check) == 0) {
            mysqli_query($con, "INSERT INTO wishlist (user_id, product_id) VALUES ($user_id, $product_id)");
        }
    } elseif($action == 'remove') {
        mysqli_query($con, "DELETE FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");
    }
    
    header("Location: wishlist.php");
    exit();
}

// Get products
$products = mysqli_query($con, "SELECT * FROM ecommerce ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookLy | Wishlist & Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }
        
        /* Light Mode */
        body.light-mode {
            background: #f8f9fa;
            color: #333;
        }
        
        /* Dark Mode */
        body.dark-mode {
            background: #1a1a2e;
            color: #eee;
        }
        body.dark-mode .navbar,
        body.dark-mode .product-card,
        body.dark-mode .product-info {
            background: #16213e;
            color: #eee;
        }
        body.dark-mode .product-title {
            color: #fff;
        }
        body.dark-mode .top-bar {
            background: #0f0f23;
        }
        
        .top-bar {
            background: linear-gradient(135deg, #07376e, #0a4a8a);
            color: white;
            padding: 8px 0;
            font-size: 13px;
        }
        .top-bar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        .navbar {
            background: white;
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .logo {
            font-size: 32px;
            font-weight: 800;
            text-decoration: none;
        }
        .logo-blue { color: #07376e; }
        .logo-orange { color: #FF7F00; }
        .cart-icon {
            position: relative;
            font-size: 30px;
            color: #07376e;
            text-decoration: none;
        }
        .cart-count {
            position: absolute;
            top: -10px;
            right: -12px;
            background: #FF7F00;
            color: white;
            font-size: 11px;
            padding: 3px 7px;
            border-radius: 50%;
        }
        .theme-toggle {
            background: #FF7F00;
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-left: 15px;
        }
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .product-img {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #fafafa;
        }
        .product-img img {
            max-width: 100%;
            max-height: 170px;
            object-fit: contain;
        }
        .product-info {
            padding: 15px;
            background: white;
        }
        .product-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            height: 40px;
            overflow: hidden;
        }
        .product-price {
            font-size: 20px;
            font-weight: 800;
            color: #FF7F00;
            margin-bottom: 10px;
        }
        .btn-add {
            background: #FF7F00;
            color: white;
            border: none;
            width: 100%;
            padding: 8px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-wishlist {
            background: none;
            border: 1px solid #ddd;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 8px;
            width: 100%;
        }
        .btn-wishlist.active {
            background: #dc3545;
            color: white;
            border-color: #dc3545;
        }
        footer {
            background: #1a1a2e;
            color: #888;
            padding: 50px 0 20px;
            margin-top: 50px;
        }
    </style>
</head>
<body class="<?php echo $current_theme == 'dark' ? 'dark-mode' : 'light-mode'; ?>">

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <i class="bi bi-telephone-fill"></i> 0800-BOOKLY
            </div>
            <div class="col-md-6 text-end">
                <a href="wishlist.php"><i class="bi bi-heart"></i> Wishlist</a>
                <?php if(isset($_SESSION['user_name'])): ?>
                    <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
                    <a href="signin.php?logout=1">Logout</a>
                <?php else: ?>
                    <a href="signin.php"><i class="bi bi-person-circle"></i> Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Navbar -->
<div class="navbar">
    <div class="container">
        <div class="row align-items-center w-100">
            <div class="col-md-3">
                <a href="wishlist.php" class="logo">
                    <span class="logo-blue">Book</span><span class="logo-orange">Ly</span>
                </a>
            </div>
            <div class="col-md-6">
                <form class="d-flex" method="GET">
                    <input type="text" name="search" class="form-control" placeholder="Search books...">
                    <button type="submit" class="btn btn-warning ms-2">Search</button>
                </form>
            </div>
            <div class="col-md-3 text-end">
                <a href="billfile.php" class="cart-icon">
                    <i class="bi bi-cart3"></i>
                    <?php if(!empty($_SESSION['cart'])): ?>
                    <span class="cart-count"><?php echo count($_SESSION['cart']); ?></span>
                    <?php endif; ?>
                </a>
                <button class="theme-toggle" onclick="toggleTheme()">
                    <i class="bi bi-<?php echo $current_theme == 'dark' ? 'sun-fill' : 'moon-fill'; ?>"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Products Section -->
<div class="container my-5">
    <div class="row g-4">
        <?php 
        $search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
        
        if($search != '') {
            $query = "SELECT * FROM ecommerce WHERE pname LIKE '%$search%' ORDER BY id DESC";
        } else {
            $query = "SELECT * FROM ecommerce ORDER BY id DESC";
        }
        
        $result = mysqli_query($con, $query);
        
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $price = (float)$row['price'];
                
                // Check if in wishlist
                $in_wishlist = false;
                if(isset($_SESSION['user_id'])) {
                    $check = mysqli_query($con, "SELECT * FROM wishlist WHERE user_id={$_SESSION['user_id']} AND product_id={$row['id']}");
                    $in_wishlist = mysqli_num_rows($check) > 0;
                }
        ?>
        <div class="col-md-3">
            <div class="product-card">
                <div class="product-img">
                    <img src="upload/<?php echo $row['pimg']; ?>" alt="<?php echo $row['pname']; ?>">
                </div>
                <div class="product-info">
                    <div class="product-title"><?php echo $row['pname']; ?></div>
                    <div class="product-price">Rs. <?php echo number_format($price); ?></div>
                    
                    <a href="?wishlist_action=<?php echo $in_wishlist ? 'remove' : 'add'; ?>&product_id=<?php echo $row['id']; ?>" 
                       class="btn-wishlist <?php echo $in_wishlist ? 'active' : ''; ?>">
                        <i class="bi bi-<?php echo $in_wishlist ? 'heart-fill' : 'heart'; ?>"></i> 
                        <?php echo $in_wishlist ? 'Added to Wishlist' : 'Add to Wishlist'; ?>
                    </a>
                    
                    <form method="POST" action="billfile.php">
                        <input type="hidden" name="PName" value="<?php echo $row['pname']; ?>">
                        <input type="hidden" name="PPrice" value="<?php echo $price; ?>">
                        <input type="hidden" name="PQuantity" value="1">
                        <button type="submit" name="addCart" class="btn-add">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php 
            }
        } else {
            echo "<div class='col-12 text-center'>No books found!</div>";
        }
        ?>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container text-center">
        <p>&copy; 2026 BookLy - Premium Online Bookstore. All rights reserved.</p>
    </div>
</footer>

<script>
function toggleTheme() {
    const body = document.body;
    const isDark = body.classList.contains('dark-mode');
    
    if(isDark) {
        body.classList.remove('dark-mode');
        body.classList.add('light-mode');
        window.location.href = '?theme=light';
    } else {
        body.classList.remove('light-mode');
        body.classList.add('dark-mode');
        window.location.href = '?theme=dark';
    }
}
</script>

</body>
</html>