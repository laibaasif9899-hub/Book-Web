<?php
session_start();
include 'config.php';

// Handle Add to Cart
if(isset($_POST['addCart'])) {
    $pname = $_POST['PName'];
    $pprice = $_POST['PPrice'];
    $pqty = $_POST['PQuantity'];
    
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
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
    
    $cat = isset($_GET['cat']) ? $_GET['cat'] : 'all';
    echo "<script>alert('✓ {$pname} added to cart!'); window.location.href='category.php?cat={$cat}';</script>";
    exit();
}

// Get category from URL
$category_slug = isset($_GET['cat']) ? $_GET['cat'] : 'all';

// Define categories
$categories = [
    'computer_science' => 'Computer Science',
    'islamic_books' => 'Islamic Books',
    'fiction' => 'Fiction',
    'academic' => 'Academic',
    'childrens' => "Children's Books",
    'bestsellers' => 'Best Sellers',
    'new_arrivals' => 'New Arrivals',
    'all' => 'All Books'
];

// Get category name
$category_name = isset($categories[$category_slug]) ? $categories[$category_slug] : 'All Books';

// Colors for different categories
$header_colors = [
    'computer_science' => 'linear-gradient(135deg, #07376e, #0a4a8a)',
    'islamic_books' => 'linear-gradient(135deg, #2e7d32, #1b5e20)',
    'fiction' => 'linear-gradient(135deg, #6a1b9a, #8e24aa)',
    'academic' => 'linear-gradient(135deg, #c62828, #d32f2f)',
    'childrens' => 'linear-gradient(135deg, #ed6c02, #f57c00)',
    'bestsellers' => 'linear-gradient(135deg, #d84315, #e64a19)',
    'new_arrivals' => 'linear-gradient(135deg, #00838f, #0097a7)',
    'all' => 'linear-gradient(135deg, #07376e, #0a4a8a)'
];

$header_color = isset($header_colors[$category_slug]) ? $header_colors[$category_slug] : $header_colors['all'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_name; ?> - BookLy</title>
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
            background: #f8f9fa;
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
        
        .top-bar a:hover {
            color: #FF7F00;
        }
        
        .main-navbar {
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
        
        .logo-blue {
            color: #07376e;
        }
        
        .logo-orange {
            color: #FF7F00;
        }
        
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
            font-weight: bold;
        }
        
        .category-header {
            background: <?php echo $header_color; ?>;
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .category-header h1 {
            font-size: 48px;
            font-weight: 800;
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
            cursor: pointer;
        }
        
        .product-img img {
            max-width: 100%;
            max-height: 170px;
            object-fit: contain;
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            height: 40px;
            overflow: hidden;
            text-decoration: none;
            color: #222;
            display: block;
        }
        
        .product-title:hover {
            color: #FF7F00;
        }
        
        .product-price {
            font-size: 20px;
            font-weight: 800;
            color: #FF7F00;
            margin-bottom: 10px;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }
        
        .qty-btn {
            background: white;
            border: 1px solid #ddd;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .qty-btn:hover {
            background: #FF7F00;
            color: white;
        }
        
        .qty-input {
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 5px;
        }
        
        .btn-add {
            background: linear-gradient(135deg, #FF7F00, #e67200);
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,127,0,0.3);
        }
        
        .category-nav {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 10px 0;
            position: sticky;
            top: 77px;
            z-index: 999;
            overflow-x: auto;
        }
        
        .category-nav .nav-link {
            color: #555;
            font-weight: 500;
            white-space: nowrap;
        }
        
        .category-nav .nav-link:hover,
        .category-nav .nav-link.active {
            color: #FF7F00;
        }
        
        footer {
            background: #1a1a2e;
            color: #888;
            padding: 50px 0 20px;
            margin-top: 50px;
        }
        
        footer h5 {
            color: white;
        }
        
        footer a {
            color: #888;
            text-decoration: none;
        }
        
        footer a:hover {
            color: #FF7F00;
        }
        
        .copyright {
            border-top: 1px solid #333;
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .product-img {
                height: 150px;
            }
            .category-header h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <i class="bi bi-telephone-fill"></i> 0800-BOOKLY &nbsp;&nbsp;
                <i class="bi bi-envelope-fill"></i> support@bookly.pk
            </div>
            <div class="col-md-6 text-end">
                <a href="#"><i class="bi bi-heart"></i> Wishlist</a>
                <a href="#"><i class="bi bi-truck"></i> Track Order</a>
                <?php if(isset($_SESSION['user_name'])): ?>
                    <a href="signin.php?logout=1"><i class="bi bi-box-arrow-right"></i> Logout</a>
                <?php else: ?>
                    <a href="signin.php"><i class="bi bi-person-circle"></i> Sign In</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<div class="main-navbar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3">
                <a href="userheaderindex.php" class="logo">
                    <span class="logo-blue">Book</span><span class="logo-orange">Ly</span>
                </a>
            </div>
            <div class="col-md-6">
                <form class="d-flex" method="GET" action="category.php">
                    <input type="hidden" name="cat" value="<?php echo $category_slug; ?>">
                    <input type="text" name="search" class="form-control" placeholder="Search books..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    <button type="submit" class="btn btn-warning ms-2">Search</button>
                </form>
            </div>
            <div class="col-md-3 text-end">
                <a href="billfile.php" class="cart-icon">
                    <i class="bi bi-cart3"></i>
                    <?php 
                    $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                    if($cart_count > 0): 
                    ?>
                    <span class="cart-count"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
                <?php if(isset($_SESSION['user_name'])): ?>
                    <span class="ms-3 text-dark">Hi, <?php echo $_SESSION['user_name']; ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Category Navigation -->
<div class="category-nav">
    <div class="container">
        <ul class="nav">
            <li class="nav-item">
                <a class="nav-link <?php echo $category_slug == 'all' ? 'active' : ''; ?>" href="category.php?cat=all">
                    <i class="bi bi-grid"></i> All Books
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $category_slug == 'computer_science' ? 'active' : ''; ?>" href="category.php?cat=computer_science">
                    <i class="bi bi-laptop"></i> Computer Science
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $category_slug == 'islamic_books' ? 'active' : ''; ?>" href="category.php?cat=islamic_books">
                    <i class="bi bi-star"></i> Islamic Books
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $category_slug == 'fiction' ? 'active' : ''; ?>" href="category.php?cat=fiction">
                    <i class="bi bi-book"></i> Fiction
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $category_slug == 'academic' ? 'active' : ''; ?>" href="category.php?cat=academic">
                    <i class="bi bi-mortarboard"></i> Academic
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $category_slug == 'childrens' ? 'active' : ''; ?>" href="category.php?cat=childrens">
                    <i class="bi bi-emoji-smile"></i> Children's Books
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $category_slug == 'bestsellers' ? 'active' : ''; ?>" href="category.php?cat=bestsellers">
                    <i class="bi bi-trophy"></i> Best Sellers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $category_slug == 'new_arrivals' ? 'active' : ''; ?>" href="category.php?cat=new_arrivals">
                    <i class="bi bi-stars"></i> New Arrivals
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Category Header -->
<div class="category-header">
    <div class="container">
        <h1><i class="bi bi-book"></i> <?php echo $category_name; ?></h1>
        <p>Explore our amazing collection of <?php echo $category_name; ?></p>
    </div>
</div>

<!-- Products Section -->
<div class="container mb-5">
    <div class="row g-4">
        <?php 
        $search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
        
        // Build query based on category
        if($category_slug == 'all') {
            if($search != '') {
                $query = "SELECT * FROM ecommerce WHERE pname LIKE '%$search%' ORDER BY id DESC";
            } else {
                $query = "SELECT * FROM ecommerce ORDER BY id DESC";
            }
        } else {
            if($search != '') {
                $query = "SELECT * FROM ecommerce WHERE pages = '$category_slug' AND pname LIKE '%$search%' ORDER BY id DESC";
            } else {
                $query = "SELECT * FROM ecommerce WHERE pages = '$category_slug' ORDER BY id DESC";
            }
        }
        
        $result = mysqli_query($con, $query);
        
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                // FIX: Price ko properly handle karo
                $product_price = !empty($row['price']) ? (float)$row['price'] : 0;
        ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
                <!-- Clickable Image -->
                <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="text-decoration-none">
                    <div class="product-img">
                        <img src="upload/<?php echo $row['pimg']; ?>" alt="<?php echo $row['pname']; ?>">
                    </div>
                </a>
                <div class="product-info">
                    <!-- Clickable Title -->
                    <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="product-title">
                        <?php echo $row['pname']; ?>
                    </a>
                    <div class="product-price">Rs. <?php echo number_format($product_price, 0); ?></div>
                    
                    <div class="quantity-selector">
                        <button type="button" class="qty-btn" onclick="changeQty(this, -1, <?php echo $row['id']; ?>)">-</button>
                        <input type="number" class="qty-input" id="qty_<?php echo $row['id']; ?>" value="1" min="1" max="99">
                        <button type="button" class="qty-btn" onclick="changeQty(this, 1, <?php echo $row['id']; ?>)">+</button>
                    </div>
                    
                    <form method="POST">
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
                    <h4>No books found in this category!</h4>
                    <p>Add books from admin panel with category: <strong>$category_slug</strong></p>
                    <a href='Megaproductpage.php' class='btn btn-warning'>Add Books</a>
                  </div>";
        }
        ?>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5>BookLy</h5>
                <p>Pakistan's largest online bookstore. Millions of books delivered with love across the country.</p>
            </div>
            <div class="col-md-2 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Categories</h5>
                <ul class="list-unstyled">
                    <li><a href="category.php?cat=computer_science">Computer Science</a></li>
                    <li><a href="category.php?cat=islamic_books">Islamic Books</a></li>
                    <li><a href="category.php?cat=fiction">Fiction</a></li>
                    <li><a href="category.php?cat=childrens">Children's Books</a></li>
                     <li><a href="category.php?cat=childrens">story book</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Contact</h5>
                <ul class="list-unstyled">
                    <li><i class="bi bi-telephone"></i> 0800-BOOKLY</li>
                    <li><i class="bi bi-envelope"></i> support@bookly.pk</li>
                    <li><i class="bi bi-geo-alt"></i> Karachi, Pakistan</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2026 BookLy - Premium Online Bookstore. All rights reserved.</p>
        </div>
    </div>
</footer>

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
</script>
</body>
</html>