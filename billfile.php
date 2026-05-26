<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle Remove Item
if (isset($_GET['remove'])) {
    $index = $_GET['remove'];
    if (isset($_SESSION['cart'][$index])) {
        array_splice($_SESSION['cart'], $index, 1);
    }
    header("location: billfile.php");
    exit();
}

// Handle Update Quantity
if (isset($_POST['update_qty'])) {
    $index = $_POST['item_index'];
    $new_qty = $_POST['new_qty'];
    if (isset($_SESSION['cart'][$index]) && $new_qty > 0) {
        $_SESSION['cart'][$index]['qty'] = $new_qty;
    }
    header("location: billfile.php");
    exit();
}

// Handle Clear Cart
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("location: billfile.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | BookLy</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary-blue: #07376e;
            --accent-orange: #FF7F00;
        }
        
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .cart-container {
            max-width: 1200px;
            margin: 30px auto;
        }
        
        .cart-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .cart-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-orange));
            color: white;
            padding: 20px;
        }
        
        .cart-header h2 {
            margin: 0;
            font-size: 24px;
        }
        
        .cart-item {
            border-bottom: 1px solid #eee;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .cart-item:hover {
            background-color: #fafafa;
        }
        
        .item-image {
            width: 80px;
            height: 100px;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .item-image i {
            font-size: 50px;
            color: var(--accent-orange);
        }
        
        .item-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .item-price {
            color: var(--accent-orange);
            font-weight: 700;
            font-size: 18px;
        }
        
        .quantity-input {
            width: 80px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 8px;
        }
        
        .btn-update {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 6px;
            font-size: 12px;
        }
        
        .btn-remove {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }
        
        .cart-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .summary-total {
            font-size: 24px;
            font-weight: 800;
            color: var(--accent-orange);
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-orange));
            color: white;
            border: none;
            padding: 15px;
            width: 100%;
            font-weight: 600;
            font-size: 18px;
            border-radius: 10px;
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-cart i {
            font-size: 80px;
            color: #ddd;
        }
        
        @media (max-width: 768px) {
            .cart-item {
                flex-direction: column;
                text-align: center;
            }
            .item-actions {
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="userheaderindex.php">
            <span style="color: var(--primary-blue)">Book</span><span style="color: var(--accent-orange)">Ly</span>
        </a>
        <a href="userheaderindex.php" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Continue Shopping
        </a>
    </div>
</nav>

<div class="container cart-container">
    <div class="cart-card">
        <div class="cart-header">
            <h2><i class="bi bi-cart3"></i> Your Shopping Cart</h2>
            <p class="mb-0 mt-2">Review and manage your books</p>
        </div>
        
        <div class="cart-items">
            <?php if(empty($_SESSION['cart'])): ?>
                <!-- Empty Cart -->
                <div class="empty-cart">
                    <i class="bi bi-cart-x"></i>
                    <h3 class="mt-3">Your cart is empty!</h3>
                    <p class="text-muted">Looks like you haven't added any books yet.</p>
                    <a href="userheaderindex.php" class="btn btn-warning mt-3">
                        <i class="bi bi-book"></i> Browse Books
                    </a>
                </div>
            <?php else: ?>
                <!-- Cart Items -->
                <?php 
                $total = 0;
                $counter = 1;
                foreach($_SESSION['cart'] as $index => $item): 
                    $item_total = $item['price'] * $item['qty'];
                    $total += $item_total;
                ?>
                <div class="cart-item">
                    <div class="row align-items-center">
                        <div class="col-md-1">
                            <div class="item-image">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="item-price">Rs. <?php echo number_format($item['price']); ?></div>
                        </div>
                        <div class="col-md-3">
                            <form method="POST" action="" class="d-flex gap-2 align-items-center">
                                <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                <label class="me-2">Qty:</label>
                                <input type="number" name="new_qty" value="<?php echo $item['qty']; ?>" 
                                       min="1" max="99" class="quantity-input">
                                <button type="submit" name="update_qty" class="btn-update">
                                    <i class="bi bi-arrow-repeat"></i> Update
                                </button>
                            </form>
                        </div>
                        <div class="col-md-2">
                            <div class="fw-bold fs-5" style="color: var(--accent-orange);">
                                Rs. <?php echo number_format($item_total); ?>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <a href="?remove=<?php echo $index; ?>" 
                               class="btn-remove" 
                               onclick="return confirm('Remove <?php echo htmlspecialchars($item['name']); ?> from cart?')">
                                <i class="bi bi-trash"></i> Remove
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Cart Summary -->
                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Subtotal (<?php echo count($_SESSION['cart']); ?> items)</span>
                        <span class="fw-bold">Rs. <?php echo number_format($total); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span class="fw-bold">Free</span>
                    </div>
                    <div class="summary-row border-0">
                        <span class="fs-4 fw-bold">Total Amount</span>
                        <span class="summary-total">Rs. <?php echo number_format($total); ?></span>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <a href="?clear=1" class="btn btn-outline-danger w-100" 
                               onclick="return confirm('Clear entire cart?')">
                                <i class="bi bi-trash3"></i> Clear Cart
                            </a>
                        </div>
                        <div class="col-md-6">
                           <a href="checkout.php" class="btn-checkout text-decoration-none text-white d-block text-center">
    <i class="bi bi-credit-card"></i> Proceed to Checkout
</a>
                                <i class="bi bi-credit-card"></i> Proceed to Checkout
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function checkout() {
    <?php if(!empty($_SESSION['cart'])): ?>
    // Professional toast instead of alert
    showCheckoutToast('Order placed successfully! 📚 Thank you for shopping with BookLy');
    <?php endif; ?>
}

function showCheckoutToast(message) {
    // Create toast element
    let toast = document.getElementById('checkout-toast');
    if(!toast) {
        toast = document.createElement('div');
        toast.id = 'checkout-toast';
        toast.style.cssText = 'position:fixed;bottom:30px;right:30px;background:linear-gradient(135deg,#28a745,#20c997);color:white;padding:15px 25px;border-radius:12px;z-index:9999;box-shadow:0 10px 30px rgba(0,0,0,0.2);font-weight:500;transform:translateX(50px);opacity:0;transition:all 0.3s ease;';
        document.body.appendChild(toast);
    }
    toast.innerHTML = '<i class="bi bi-check-circle-fill"></i> ' + message;
    toast.style.transform = 'translateX(0)';
    toast.style.opacity = '1';
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(50px)';
    }, 3000);
}
</script>

</body>
</html>