<?php
session_start();
include 'config.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product details
$product_query = "SELECT * FROM ecommerce WHERE id = $product_id";
$product_result = mysqli_query($con, $product_query);
$product = mysqli_fetch_assoc($product_result);

if(!$product) {
    echo "<script>alert('Product not found!'); window.location.href='userheaderindex.php';</script>";
    exit();
}

// FIX: Price ko properly handle karo
$product_price = 0;
if(!empty($product['price']) && is_numeric($product['price'])) {
    $product_price = (float)$product['price'];
}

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
    
    echo "<script>alert('✓ {$pname} added to cart!'); window.location.href='product-detail.php?id=$product_id';</script>";
    exit();
}

// Handle Buy Now
if(isset($_POST['buyNow'])) {
    $pname = $_POST['PName'];
    $pprice = $_POST['PPrice'];
    $pqty = $_POST['PQuantity'];
    
    $_SESSION['cart'] = array();
    $_SESSION['cart'][] = array(
        'name' => $pname,
        'price' => $pprice,
        'qty' => $pqty
    );
    
    echo "<script>window.location.href='billfile.php';</script>";
    exit();
}

// Get Reviews
$reviews_query = "SELECT * FROM product_reviews WHERE product_id = $product_id AND status = 'approved' ORDER BY created_at DESC";
$reviews_result = mysqli_query($con, $reviews_query);

// Get Average Rating
$avg_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM product_reviews WHERE product_id = $product_id AND status = 'approved'";
$avg_result = mysqli_query($con, $avg_query);
$rating_data = mysqli_fetch_assoc($avg_result);
$avg_rating = round($rating_data['avg_rating'], 1);
$total_reviews = $rating_data['total_reviews'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['pname']; ?> - BookLy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        .product-image {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .product-image img {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
        }
        .product-details {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .product-title {
            font-size: 32px;
            font-weight: 800;
            color: #07376e;
        }
        .product-price {
            font-size: 36px;
            font-weight: 800;
            color: #FF7F00;
        }
        .rating-stars {
            color: #ffc107;
            font-size: 20px;
        }
        .review-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
        }
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 20px 0;
        }
        .qty-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid #ddd;
            background: white;
            font-weight: bold;
            cursor: pointer;
        }
        .qty-input {
            width: 70px;
            text-align: center;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        .btn-cart {
            background: #FF7F00;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
        }
        .btn-buy {
            background: #28a745;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
        }
        .back-btn {
            background: #07376e;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
            display: inline-block;
        }
        .back-btn:hover {
            background: #0a4a8a;
            color: white;
        }
    </style>
</head>
<body>

<!-- Simple Navbar -->
<div class="bg-dark text-white py-2">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <i class="bi bi-telephone-fill"></i> 0800-BOOKLY
            </div>
            <div class="col-md-6 text-end">
                <?php if(isset($_SESSION['user_name'])): ?>
                    <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
                    <a href="signin.php?logout=1" class="text-white ms-3">Logout</a>
                <?php else: ?>
                    <a href="signin.php" class="text-white">Sign In</a>
                <?php endif; ?>
                <a href="billfile.php" class="text-white ms-3"><i class="bi bi-cart3"></i> Cart</a>
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-2" href="userheaderindex.php">
            <span style="color:#07376e">Book</span><span style="color:#FF7F00">Ly</span>
        </a>
    </div>
</nav>

<!-- Product Detail -->
<div class="container my-5">
    <div class="mb-3">
        <a href="javascript:history.back()" class="back-btn"><i class="bi bi-arrow-left"></i> Back to Shop</a>
    </div>
    
    <div class="row g-4">
        <!-- Image -->
        <div class="col-md-5">
            <div class="product-image text-center">
                <img src="upload/<?php echo $product['pimg']; ?>" alt="<?php echo $product['pname']; ?>">
            </div>
        </div>
        
        <!-- Details -->
        <div class="col-md-7">
            <div class="product-details">
                <h1 class="product-title"><?php echo $product['pname']; ?></h1>
                
                <!-- Rating -->
                <div class="rating-stars my-2">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <?php if($i <= $avg_rating): ?>
                            <i class="bi bi-star-fill"></i>
                        <?php elseif($i - 0.5 <= $avg_rating): ?>
                            <i class="bi bi-star-half"></i>
                        <?php else: ?>
                            <i class="bi bi-star"></i>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <span class="text-dark ms-2">(<?php echo $total_reviews; ?> reviews)</span>
                </div>
                
                <!-- FIXED: Price with proper number_format -->
                <div class="product-price my-3">
                    Rs. <?php echo number_format($product_price); ?>
                </div>
                
                <!-- Description -->
                <div class="mb-4">
                    <h5>📖 About this book:</h5>
                    <p class="text-muted"><?php echo !empty($product['description']) ? $product['description'] : 'No description available for this book.'; ?></p>
                </div>
                
                <!-- Quantity -->
                <div class="quantity-selector">
                    <button type="button" class="qty-btn" onclick="changeQty(-1)">-</button>
                    <input type="number" class="qty-input" id="quantity" value="1" min="1" max="99">
                    <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
                </div>
                
                <!-- Buttons -->
                <div class="d-flex gap-3">
                    <form method="POST">
                        <input type="hidden" name="PName" value="<?php echo $product['pname']; ?>">
                        <input type="hidden" name="PPrice" value="<?php echo $product_price; ?>">
                        <input type="hidden" name="PQuantity" id="cartQuantity" value="1">
                        <button type="submit" name="addCart" class="btn-cart">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                    
                    <form method="POST">
                        <input type="hidden" name="PName" value="<?php echo $product['pname']; ?>">
                        <input type="hidden" name="PPrice" value="<?php echo $product_price; ?>">
                        <input type="hidden" name="PQuantity" id="buyQuantity" value="1">
                        <button type="submit" name="buyNow" class="btn-buy">
                            <i class="bi bi-lightning-charge"></i> Buy Now
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="product-details">
                <h3><i class="bi bi-chat-dots"></i> Customer Reviews</h3>
                <hr>
                
                <?php if($total_reviews > 0): ?>
                    <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                        <div class="review-card">
                            <div class="d-flex justify-content-between">
                                <strong><?php echo $review['user_name']; ?></strong>
                                <small><?php echo date('d M Y', strtotime($review['created_at'])); ?></small>
                            </div>
                            <div class="rating-stars">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <?php if($i <= $review['rating']): ?>
                                        <i class="bi bi-star-fill"></i>
                                    <?php else: ?>
                                        <i class="bi bi-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <p class="mb-0 mt-2"><?php echo nl2br($review['review']); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center text-muted">No reviews yet. Be the first to review!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function changeQty(change) {
    let input = document.getElementById('quantity');
    let newVal = parseInt(input.value) + change;
    if (newVal < 1) newVal = 1;
    if (newVal > 99) newVal = 99;
    input.value = newVal;
    document.getElementById('cartQuantity').value = newVal;
    document.getElementById('buyQuantity').value = newVal;
}
</script>
</body>
</html>