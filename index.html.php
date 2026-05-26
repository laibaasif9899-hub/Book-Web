<?php
session_start();
include 'config.php';

// Handle Add to Cart with quantity
if(isset($_POST['addCart'])) {
    $pname = $_POST['PName'];
    $pprice = $_POST['PPrice'];
    $pqty = $_POST['PQuantity'];
    
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    // Check if product already exists
    $exists = false;
    foreach($_SESSION['cart'] as $key => $item) {
        if($item['name'] == $pname) {
            $_SESSION['cart'][$key]['qty'] += $pqty;
            $exists = true;
            break;
        }
    }
    
    if(!$exists) {
        $_SESSION['cart'][] = array(
            'name' => $pname,
            'price' => $pprice,
            'qty' => $pqty
        );
    }
    
    // Store toast message in session instead of alert
    $_SESSION['toast_message'] = $pname;
    $_SESSION['toast_type'] = 'success';
    header('Location: userheaderindex.php');
    exit();
}

// Show toast message if exists (from cart or signin)
$toast_product = isset($_SESSION['toast_message']) ? $_SESSION['toast_message'] : '';
$toast_type = isset($_SESSION['toast_type']) ? $_SESSION['toast_type'] : 'success';
unset($_SESSION['toast_message']);
unset($_SESSION['toast_type']);

$products = mysqli_query($con, "SELECT * FROM ecommerce ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookLy | Premium Online Bookstore Pakistan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }
        
        /* Animated Top Bar */
        .top-bar {
            background: linear-gradient(135deg, #07376e, #0a4a8a, #0d5ca3);
            color: white;
            padding: 10px 0;
            font-size: 13px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .top-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shine 3s infinite;
        }
        
        @keyframes shine {
            100% { left: 100%; }
        }
        
        .top-bar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            transition: all 0.3s;
        }
        
        .top-bar a:hover {
            color: #FF7F00;
            transform: translateY(-2px);
        }
        
        /* Main Navbar */
        .main-navbar {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 15px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo {
            font-size: 36px;
            font-weight: 800;
            text-decoration: none;
            position: relative;
            display: inline-block;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .logo-blue {
            color: #07376e;
        }
        
        .logo-orange {
            color: #FF7F00;
            position: relative;
        }
        
        .logo-orange::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: #FF7F00;
            border-radius: 2px;
        }
        
        .search-box {
            width: 100%;
            max-width: 550px;
        }
        
        .search-box input {
            border: 2px solid #FF7F00;
            border-right: none;
            padding: 12px 18px;
            border-radius: 50px 0 0 50px;
            font-size: 14px;
            background: white;
        }
        
        .search-box input:focus {
            box-shadow: none;
            border-color: #FF7F00;
        }
        
        .search-box button {
            background: linear-gradient(135deg, #FF7F00, #e67200);
            border: 2px solid #FF7F00;
            color: white;
            padding: 12px 25px;
            border-radius: 0 50px 50px 0;
            transition: all 0.3s;
        }
        
        .search-box button:hover {
            background: #e67200;
            transform: scale(1.02);
        }
        
        .cart-icon {
            position: relative;
            font-size: 32px;
            color: #07376e;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .cart-icon:hover {
            transform: scale(1.1);
            color: #FF7F00;
        }
        
        .cart-count {
            position: absolute;
            top: -10px;
            right: -12px;
            background: linear-gradient(135deg, #FF7F00, #ff9944);
            color: white;
            font-size: 11px;
            padding: 3px 7px;
            border-radius: 50%;
            font-weight: bold;
            animation: pulse 1s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* Category Bar */
        .category-bar {
            background: linear-gradient(135deg, #ffffff, #fefefe);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 0;
            position: sticky;
            top: 77px;
            z-index: 999;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .category-bar .nav-link {
            color: #555;
            font-weight: 600;
            padding: 14px 22px;
            transition: all 0.3s;
            position: relative;
        }
        
        .category-bar .nav-link:hover {
            color: #FF7F00;
            background: rgba(255,127,0,0.05);
        }
        
        .category-bar .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(135deg, #FF7F00, #ff9944);
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        
        .category-bar .nav-link:hover::after {
            width: 80%;
        }
        
        /* Hero Slider */
        .hero-section {
            margin-top: 0;
            position: relative;
        }
        
        .carousel-item {
            height: 550px;
            position: relative;
        }
        
        .carousel-item img {
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7);
        }
        
        .carousel-caption {
            bottom: 120px;
            text-align: left;
            z-index: 2;
        }
        
        .carousel-caption h1 {
            font-size: 58px;
            font-weight: 800;
            animation: slideInLeft 0.8s;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
        }
        
        .carousel-caption p {
            font-size: 20px;
            animation: slideInLeft 1s;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-80px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Section Title */
        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            padding-bottom: 15px;
            position: relative;
        }
        
        .section-title h2 {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #07376e, #0a4a8a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2::before {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 70px;
            height: 4px;
            background: linear-gradient(135deg, #FF7F00, #ff9944);
            border-radius: 2px;
        }
        
        .section-title a {
            background: linear-gradient(135deg, #FF7F00, #e67200);
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .section-title a:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(255,127,0,0.3);
        }
        
        /* Product Cards Premium */
        .product-card {
            background: linear-gradient(135deg, #ffffff, #fefefe);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            height: 100%;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .product-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: linear-gradient(135deg, #FF7F00, #ff9944);
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 5px 12px;
            border-radius: 20px;
            z-index: 1;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        /* Wishlist Heart Icon - Top Right Corner */
        .wishlist-icon {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255,255,255,0.95);
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc3545;
            font-size: 18px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            z-index: 10;
        }
        
        .wishlist-icon:hover {
            transform: scale(1.1);
            background: #dc3545;
            color: white;
            box-shadow: 0 4px 12px rgba(220,53,69,0.3);
        }
        
        .wishlist-icon.active {
            background: #dc3545;
            color: white;
        }
        
        .product-img {
            height: 240px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #fafafa, #ffffff);
            position: relative;
            overflow: hidden;
        }
        
        .product-img img {
            max-width: 100%;
            max-height: 180px;
            object-fit: contain;
            transition: transform 0.5s;
            cursor: pointer;
        }
        
        .product-card:hover .product-img img {
            transform: scale(1.08);
        }
        
        .product-info {
            padding: 18px;
            background: white;
        }
        
        .product-title {
            font-size: 15px;
            font-weight: 700;
            color: #222;
            margin-bottom: 10px;
            height: 42px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            text-decoration: none;
            cursor: pointer;
        }
        
        .product-title:hover {
            color: #FF7F00;
        }
        
        .product-price {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, #FF7F00, #e67200);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }
        
        .original-price {
            font-size: 13px;
            color: #999;
            text-decoration: line-through;
            margin-left: 10px;
            font-weight: normal;
        }
        
        .discount-badge {
            font-size: 12px;
            color: #28a745;
            font-weight: 700;
            margin-left: 8px;
        }
        
        .rating {
            color: #ffc107;
            font-size: 13px;
            margin-bottom: 12px;
        }
        
        .rating span {
            color: #666;
            margin-left: 5px;
        }
        
        /* Quantity Selector */
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            background: #f8f9fa;
            padding: 6px;
            border-radius: 10px;
        }
        
        .qty-btn {
            background: white;
            border: 1px solid #ddd;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            color: #07376e;
            transition: all 0.2s;
        }
        
        .qty-btn:hover {
            background: linear-gradient(135deg, #FF7F00, #e67200);
            color: white;
            border-color: #FF7F00;
        }
        
        .qty-input {
            width: 55px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 5px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .btn-add {
            background: linear-gradient(135deg, #FF7F00, #e67200);
            color: white;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .btn-add::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-add:hover::before {
            left: 100%;
        }
        
        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255,127,0,0.4);
        }
        
        /* Professional Toast Notification */
        #cart-toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 0;
            border-radius: 12px;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            min-width: 320px;
            transform: translateX(50px);
        }
        
        #cart-toast.show {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }
        
        .toast-content {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            gap: 15px;
        }
        
        .toast-icon {
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        .toast-message {
            flex: 1;
        }
        
        .toast-message h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }
        
        .toast-message p {
            margin: 0;
            font-size: 12px;
            opacity: 0.9;
        }
        
        .toast-close {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 14px;
        }
        
        .toast-close:hover {
            background: rgba(255,255,255,0.3);
        }
        
        /* Features Section */
        .features-section {
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            padding: 50px 0;
            margin: 40px 0;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .feature-box {
            text-align: center;
            padding: 25px;
            transition: all 0.3s;
            border-radius: 20px;
        }
        
        .feature-box:hover {
            transform: translateY(-8px);
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 50px;
            background: linear-gradient(135deg, #FF7F00, #ff9944);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }
        
        .feature-box h4 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #07376e;
        }
        
        .feature-box p {
            font-size: 14px;
            color: #666;
        }
        
        /* Promo Banners */
        .promo-card {
            position: relative;
            overflow: hidden;
            transition: all 0.4s;
            border-radius: 20px;
        }
        
        .promo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        
        /* Newsletter */
        .newsletter {
            background: linear-gradient(135deg, #07376e, #0a4a8a, #0d5ca3);
            padding: 60px 0;
            border-radius: 30px;
            margin: 40px 0;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .newsletter::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .newsletter input {
            border-radius: 50px 0 0 50px;
            border: none;
            padding: 14px 25px;
            font-size: 16px;
        }
        
        .newsletter button {
            border-radius: 0 50px 50px 0;
            background: linear-gradient(135deg, #FF7F00, #e67200);
            border: none;
            padding: 14px 30px;
            color: white;
            font-weight: 700;
            transition: all 0.3s;
        }
        
        .newsletter button:hover {
            transform: scale(1.02);
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, #0f0f23, #1a1a2e);
            color: #aaa;
            padding: 60px 0 25px;
            margin-top: 60px;
        }
        
        footer h5 {
            color: white;
            margin-bottom: 25px;
            font-weight: 700;
            font-size: 18px;
        }
        
        footer a {
            color: #aaa;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        footer a:hover {
            color: #FF7F00;
            transform: translateX(5px);
            display: inline-block;
        }
        
        .social-icons a {
            display: inline-block;
            margin-right: 18px;
            font-size: 22px;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            transform: translateY(-4px);
            color: #FF7F00;
        }
        
        .copyright {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 25px;
            margin-top: 40px;
            text-align: center;
        }
        
        /* Back to Top */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #FF7F00, #e67200);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            z-index: 1000;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255,127,0,0.4);
        }
        
        /* Dark Mode Styles */
        .dark-mode {
            background: #1a1a2e !important;
        }
        .dark-mode .main-navbar,
        .dark-mode .category-bar,
        .dark-mode .product-card,
        .dark-mode .product-info,
        .dark-mode .features-section,
        .dark-mode .newsletter {
            background: #16213e !important;
            color: #eee !important;
        }
        .dark-mode .product-title,
        .dark-mode .logo-blue {
            color: #fff !important;
        }
        .dark-mode .top-bar {
            background: #0f0f23 !important;
        }
        .dark-mode .category-bar .nav-link {
            color: #ccc !important;
        }
        .theme-toggle {
            background: #07376e;
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-left: 10px;
        }
        .theme-toggle:hover {
            background: #FF7F00;
            transform: scale(1.1);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .carousel-item {
                height: 350px;
            }
            .carousel-caption h1 {
                font-size: 28px;
            }
            .carousel-caption p {
                font-size: 14px;
            }
            .product-img {
                height: 180px;
            }
            .section-title h2 {
                font-size: 22px;
            }
            .category-bar {
                top: 70px;
            }
        }
    </style>
</head>
<body class="<?php echo isset($_COOKIE['theme']) && $_COOKIE['theme'] == 'dark' ? 'dark-mode' : ''; ?>">

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <i class="bi bi-telephone-fill"></i> 0800-BOOKLY &nbsp;&nbsp;
                <i class="bi bi-envelope-fill"></i> support@bookly.pk &nbsp;&nbsp;
                <i class="bi bi-whatsapp"></i> +92 300 1234567
            </div>
            <div class="col-md-6 text-end">
                <a href="wishlist.php"><i class="bi bi-heart"></i> Wishlist</a>
               
                <a href="#"><i class="bi bi-truck"></i> Track Order</a>
                <a href="signin.php"><i class="bi bi-person-circle"></i> My Account</a>
            </div>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<div class="main-navbar">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-md-2">
                <a href="userheaderindex.php" class="logo">
                    <span class="logo-blue">Book</span><span class="logo-orange">Ly</span>
                </a>
            </div>
            <div class="col-md-6">
                <form class="search-box" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search any book, author, or genre..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                        <button type="submit"><i class="bi bi-search"></i> Search</button>
                    </div>
                </form>
            </div>
            <div class="col-md-4 text-end">
                <a href="billfile.php" class="cart-icon me-4">
                    <i class="bi bi-cart3"></i>
                    <?php 
                    $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                    if($cart_count > 0): 
                    ?>
                    <span class="cart-count"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
                <button class="theme-toggle" onclick="toggleTheme()" id="themeToggleBtn">
                    <i class="bi bi-moon-fill"></i>
                </button>
                <?php if(isset($_SESSION['user_name'])): ?>
                    <span class="me-3 text-dark fw-bold">Welcome, <?php echo $_SESSION['user_name']; ?>!</span>
                    <a href="signin.php?logout=1" class="btn btn-outline-danger rounded-pill px-4">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                
                     <i class="bi bi-box-arrow-right"></i> login
                     </a>
                <?php else: ?>
                    <a href="signin.php" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Category Bar -->
<div class="category-bar">
    <div class="container">
        <ul class="nav flex-nowrap overflow-auto">
            <li class="nav-item"><a class="nav-link" href="category.php?cat=all"><i class="bi bi-grid-3x3-gap-fill"></i> All Categories</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php?cat=computer_science"><i class="bi bi-laptop"></i> Computer Science</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php?cat=fiction"><i class="bi bi-book"></i> Fiction</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php?cat=islamic_books"><i class="bi bi-star"></i> Islamic Books</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php?cat=academic"><i class="bi bi-mortarboard"></i> Academic</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php?cat=childrens"><i class="bi bi-emoji-smile"></i> Children's Books</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php?cat=bestsellers"><i class="bi bi-trophy"></i> Bestsellers</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php?cat=new_arrivals"><i class="bi bi-stars"></i> New Arrivals</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php?cat=all"><i class="bi bi-fire"></i> Hot Sale</a></li>
            <li class="nav-item"><a class="nav-link" href="category.php?cat=all"><i class="bi bi-fire"></i> story book</a></li>
        </ul>
        </ul>
    </div>
</div>

<!-- Hero Slider -->
<div id="heroCarousel" class="carousel slide hero-section" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=1920&h=550&fit=crop" class="d-block w-100" alt="Books">
            <div class="carousel-caption d-none d-md-block">
                <h1>Biggest Book Sale 🔥</h1>
                <p>Up to 50% off on thousands of books + Free Delivery on orders above Rs. 2000</p>
                <a href="category.php?cat=all" class="btn btn-warning btn-lg px-5">Shop Now →</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=1920&h=550&fit=crop" class="d-block w-100" alt="Reading">
            <div class="carousel-caption d-none d-md-block">
                <h1>New Arrivals 📖</h1>
                <p>Discover 500+ new books from world-class authors. Get 20% off on new releases!</p>
                <a href="category.php?cat=new_arrivals" class="btn btn-warning btn-lg px-5">Explore →</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=1920&h=550&fit=crop" class="d-block w-100" alt="Library">
            <div class="carousel-caption d-none d-md-block">
                <h1>Free Delivery 🚚</h1>
                <p>On all orders over Rs. 2000 anywhere in Pakistan. Cash on delivery available!</p>
                <a href="category.php?cat=all" class="btn btn-warning btn-lg px-5">Shop Now →</a>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Features Section -->
<div class="container">
    <div class="features-section">
        <div class="row">
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="bi bi-truck feature-icon"></i>
                    <h4>Free Delivery</h4>
                    <p>On orders above Rs. 2000 anywhere in Pakistan</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="bi bi-shield-check feature-icon"></i>
                    <h4>Secure Payment</h4>
                    <p>100% secure transactions with SSL encryption</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="bi bi-arrow-repeat feature-icon"></i>
                    <h4>Easy Returns</h4>
                    <p>7 days easy return policy. No questions asked!</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-box">
                    <i class="bi bi-headset feature-icon"></i>
                    <h4>24/7 Support</h4>
                    <p>Customer support anytime, anywhere. Call or WhatsApp</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Products Section -->
<div class="container my-5">
    <div class="section-title">
        <h2><i class="bi bi-star-fill text-warning me-2"></i> Featured Books</h2>
        <a href="category.php?cat=all">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    
    <div class="row g-4">
        <?php 
        $search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
        
        if($search != '') {
            $query = "SELECT * FROM ecommerce WHERE pname LIKE '%$search%'";
        } else {
            $query = "SELECT * FROM ecommerce ORDER BY id DESC LIMIT 12";
        }
        
        $result = mysqli_query($con, $query);
        
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $product_price = !empty($row['price']) ? (float)$row['price'] : 0;
                $discount = round(($product_price * 0.3));
                
                // Check if product is in wishlist
                $in_wishlist = false;
                if(isset($_SESSION['user_id'])) {
                    $check_wishlist = mysqli_query($con, "SELECT * FROM wishlist WHERE user_id={$_SESSION['user_id']} AND product_id={$row['id']}");
                    $in_wishlist = mysqli_num_rows($check_wishlist) > 0;
                }
        ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
                <span class="product-badge">BESTSELLER</span>
                
                <!-- WISHLIST HEART ICON - TOP RIGHT CORNER -->
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="wishlist-handler.php?action=<?php echo $in_wishlist ? 'remove' : 'add'; ?>&id=<?php echo $row['id']; ?>" 
                       class="wishlist-icon <?php echo $in_wishlist ? 'active' : ''; ?>">
                        <i class="bi bi-heart<?php echo $in_wishlist ? '-fill' : ''; ?>"></i>
                    </a>
                <?php else: ?>
                    <a href="signin.php" class="wishlist-icon">
                        <i class="bi bi-heart"></i>
                    </a>
                <?php endif; ?>
                
                <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="text-decoration-none">
                    <div class="product-img">
                        <img src="upload/<?php echo $row['pimg']; ?>" alt="<?php echo $row['pname']; ?>">
                    </div>
                </a>
                <div class="product-info">
                    <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="product-title text-decoration-none">
                        <?php echo $row['pname']; ?>
                    </a>
                    <div class="product-price">
                        Rs. <?php echo number_format($product_price); ?>
                        <span class="original-price">Rs. <?php echo number_format($product_price + $discount); ?></span>
                        <span class="discount-badge">-30%</span>
                    </div>
                    <div class="rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                        <span>(1,280+ reviews)</span>
                    </div>
                    
                    <div class="quantity-selector">
                        <button type="button" class="qty-btn" onclick="changeQty(this, -1, <?php echo $row['id']; ?>)">-</button>
                        <input type="number" class="qty-input" id="qty_<?php echo $row['id']; ?>" value="1" min="1" max="99">
                        <button type="button" class="qty-btn" onclick="changeQty(this, 1, <?php echo $row['id']; ?>)">+</button>
                    </div>
                    
                    <form method="POST" id="form_<?php echo $row['id']; ?>">
                        <input type="hidden" name="PName" value="<?php echo $row['pname']; ?>">
                        <input type="hidden" name="PPrice" value="<?php echo $product_price; ?>">
                        <input type="hidden" name="PQuantity" id="hidden_qty_<?php echo $row['id']; ?>" value="1">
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
            echo "<div class='col-12 text-center py-5'>
                    <i class='bi bi-emoji-frown fs-1 text-muted'></i>
                    <h4 class='mt-3'>No books found!</h4>
                    <p class='text-muted'>Click the Add Books button to add new books.</p>
                    <button class='btn btn-warning' data-bs-toggle='modal' data-bs-target='#addBookModal'>
                        <i class='bi bi-plus-circle'></i> Add Books
                    </button>
                  </div>";
        }
        ?>
    </div>
</div>

<!-- Promo Banners -->
<div class="container my-4">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="promo-card text-white rounded-4 p-4 h-100" style="background: linear-gradient(135deg, #07376e, #0a4a8a, #0d5ca3);">
                <i class="bi bi-mortarboard fs-1"></i>
                <h3 class="fw-bold mt-3">Student Discount 🎓</h3>
                <p>Get 20% off on all academic books with valid student ID. Show your ID and save big!</p>
                <span class="badge bg-warning text-dark mt-2">Limited Time Offer</span>
                <a href="category.php?cat=academic" class="btn btn-warning mt-3">Learn More →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="promo-card text-white rounded-4 p-4 h-100" style="background: linear-gradient(135deg, #1a1a2e, #2d2d3e, #1a1a3e);">
                <i class="bi bi-gift fs-1"></i>
                <h3 class="fw-bold mt-3">Buy 3 Get 1 Free 🎁</h3>
                <p>Purchase any 3 books and get 1 book absolutely free. Mix and match from any category!</p>
                <span class="badge bg-warning text-dark mt-2">Best Deal</span>
                <a href="category.php?cat=all" class="btn btn-warning mt-3">Shop Now →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="promo-card text-white rounded-4 p-4 h-100" style="background: linear-gradient(135deg, #28a745, #20c997, #1abc9c);">
                <i class="bi bi-truck fs-1"></i>
                <h3 class="fw-bold mt-3">Free Delivery 🚚</h3>
                <p>On all orders above Rs. 2000 anywhere in Pakistan. COD available in all major cities!</p>
                <span class="badge bg-warning text-dark mt-2">Pan Pakistan</span>
                <a href="category.php?cat=all" class="btn btn-warning mt-3">Learn More →</a>
            </div>
        </div>
    </div>
</div>

<!-- Newsletter Section -->
<div class="container">
    <div class="newsletter text-center">
        <h3><i class="bi bi-envelope-paper"></i> Subscribe to Our Newsletter</h3>
        <p>Get exclusive deals, new arrivals, and 10% off on your first order!</p>
        <div class="row justify-content-center mt-3">
            <div class="col-md-6">
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Enter your email address" id="newsletterEmail">
                    <button onclick="subscribeNewsletter()">Subscribe <i class="bi bi-send"></i></button>
                </div>
                <small class="d-block mt-2">No spam, unsubscribe anytime.</small>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="logo"><span class="logo-blue">Book</span><span class="logo-orange">Ly</span></h5>
                <p class="mt-3">Pakistan's largest online bookstore. Millions of books delivered with love across the country since 2020.</p>
                <div class="social-icons">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Categories</h5>
                <ul class="list-unstyled">
                    <li><a href="category.php?cat=computer_science">Computer Science</a></li>
                    <li><a href="category.php?cat=fiction">Fiction & Literature</a></li>
                    <li><a href="category.php?cat=islamic_books">Islamic Books</a></li>
                    <li><a href="category.php?cat=childrens">Children's Books</a></li>
                    <li><a href="category.php?cat=academic">Academic & Textbooks</a></li>
                    <li><a href="category.php?cat=bestsellers">Best Sellers</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Contact Info</h5>
                <ul class="list-unstyled">
                    <li><i class="bi bi-telephone"></i> 0800-BOOKLY</li>
                    <li><i class="bi bi-envelope"></i> support@bookly.pk</li>
                    <li><i class="bi bi-geo-alt"></i> DHA Phase 8, Karachi</li>
                    <li><i class="bi bi-clock"></i> Mon-Sat: 9AM - 9PM</li>
                    <li><i class="bi bi-calendar"></i> Sunday: Closed</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2026 BookLy - Premium Online Bookstore. All rights reserved. | Designed with <i class="bi bi-heart-fill text-danger"></i> for Pakistani readers</p>
        </div>
    </div>
</footer>

<!-- Add Book Modal -->
<div class="modal fade" id="addBookModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #07376e, #0a4a8a); color: white;">
                <h5 class="modal-title"><i class="bi bi-book"></i> Add New Book</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="add_book_handler.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Book Name</label>
                        <input type="text" name="pname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (Rs.)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Book Image</label>
                        <input type="file" name="pimg" class="form-control" required accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="pages" required>
                            <option value="computer_science">Computer Science</option>
                            <option value="islamic_books">Islamic Books</option>
                            <option value="fiction">Fiction</option>
                            <option value="academic">Academic</option>
                            <option value="childrens">Children's Books</option>
                            <option value="bestsellers">Best Sellers</option>
                            <option value="new_arrivals">New Arrivals</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit" class="btn btn-warning">Add Book</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Professional Cart Toast Notification -->
<div id="cart-toast">
    <div class="toast-content">
        <div class="toast-icon">
            <i class="bi bi-cart-check-fill"></i>
        </div>
        <div class="toast-message">
            <h6>Added to Cart! 🎉</h6>
            <p id="toast-product-name">Product added successfully</p>
        </div>
        <button class="toast-close" onclick="closeToast()">&times;</button>
    </div>
</div>

<!-- Back to Top Button -->
<div class="back-to-top" onclick="scrollToTop()">
    <i class="bi bi-arrow-up"></i>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function changeQty(btn, change, productId) {
    const input = document.getElementById('qty_' + productId);
    let newVal = parseInt(input.value) + change;
    if (newVal < 1) newVal = 1;
    if (newVal > 99) newVal = 99;
    input.value = newVal;
    
    const hiddenInput = document.getElementById('hidden_qty_' + productId);
    if (hiddenInput) {
        hiddenInput.value = newVal;
    }
}

function subscribeNewsletter() {
    const email = document.getElementById('newsletterEmail').value;
    if(email) {
        showToastMessage('Thank you for subscribing! 📧', 'success');
        document.getElementById('newsletterEmail').value = '';
    } else {
        showToastMessage('Please enter your email address!', 'error');
    }
}

// Professional Toast Function
function showToastMessage(message, type) {
    const toast = document.getElementById('cart-toast');
    const productSpan = document.getElementById('toast-product-name');
    productSpan.innerHTML = message;
    
    if(type === 'error') {
        toast.style.background = 'linear-gradient(135deg, #dc3545, #c82333)';
    } else {
        toast.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
    }
    
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

function closeToast() {
    document.getElementById('cart-toast').classList.remove('show');
}

window.onscroll = function() {
    const btn = document.querySelector('.back-to-top');
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
        btn.classList.add('show');
    } else {
        btn.classList.remove('show');
    }
};

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Theme Toggle Function
function toggleTheme() {
    const body = document.body;
    const btn = document.getElementById('themeToggleBtn');
    const icon = btn.querySelector('i');
    
    if(body.classList.contains('dark-mode')) {
        body.classList.remove('dark-mode');
        icon.classList.remove('bi-sun-fill');
        icon.classList.add('bi-moon-fill');
        document.cookie = "theme=light; path=/";
    } else {
        body.classList.add('dark-mode');
        icon.classList.remove('bi-moon-fill');
        icon.classList.add('bi-sun-fill');
        document.cookie = "theme=dark; path=/";
    }
}

// Load saved theme
(function() {
    const theme = document.cookie.split('; ').find(row => row.startsWith('theme='));
    if(theme && theme.split('=')[1] === 'dark') {
        document.body.classList.add('dark-mode');
        const btn = document.getElementById('themeToggleBtn');
        if(btn) {
            const icon = btn.querySelector('i');
            icon.classList.remove('bi-moon-fill');
            icon.classList.add('bi-sun-fill');
        }
    }
})();

// Show toast on page load if product was added
<?php if($toast_product): ?>
document.addEventListener('DOMContentLoaded', function() {
    showToastMessage('<?php echo $toast_product; ?> added to your cart! 🎉', 'success');
});
<?php endif; ?>

// Cart count animation
<?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
const cartBadge = document.querySelector('.cart-count');
if(cartBadge) {
    cartBadge.style.animation = 'none';
    setTimeout(() => {
        cartBadge.style.animation = 'pulse 1s infinite';
    }, 10);
}
<?php endif; ?>
</script>

</body>
</html>