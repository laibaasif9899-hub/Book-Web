<?php
session_start();
include 'config.php';

// Redirect if cart is empty
if(empty($_SESSION['cart'])) {
    header("Location: userheaderindex.php");
    exit();
}

// Redirect if not logged in
if(!isset($_SESSION['user_id'])) {
    $_SESSION['toast_message'] = "Please login to checkout!";
    $_SESSION['toast_type'] = "error";
    header("Location: signin.php");
    exit();
}

// Calculate total
$subtotal = 0;
foreach($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['qty'];
}

// COD fee
$cod_fee = 250;
$grand_total = $subtotal + $cod_fee;

// Handle Order Submission
if(isset($_POST['place_order'])) {
    $first_name = mysqli_real_escape_string($con, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($con, $_POST['last_name']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $payment_method = mysqli_real_escape_string($con, $_POST['payment_method']);
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['user_name'];
    
    // Create order number
    $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
    
    // Calculate delivery fee
    $delivery_fee = ($payment_method == 'cod') ? $cod_fee : 0;
    $total_amount = $subtotal + $delivery_fee;
    
    // FIX: Column count matches value count exactly (15 columns = 15 values)
    $order_query = "INSERT INTO orders (order_number, user_id, user_name, user_email, first_name, last_name, phone, state, city, address, payment_method, subtotal, delivery_fee, total_amount, order_status) 
                    VALUES ('$order_number', '$user_id', '$user_name', '$email', '$first_name', '$last_name', '$phone', '$state', '$city', '$address', '$payment_method', '$subtotal', '$delivery_fee', '$total_amount', 'pending')";
    
    if(mysqli_query($con, $order_query)) {
        $order_id = mysqli_insert_id($con);
        
        // Insert order items
        foreach($_SESSION['cart'] as $item) {
            $product_name = mysqli_real_escape_string($con, $item['name']);
            $product_price = $item['price'];
            $quantity = $item['qty'];
            
            $item_query = "INSERT INTO order_items (order_id, product_name, product_price, quantity) 
                           VALUES ('$order_id', '$product_name', '$product_price', '$quantity')";
            mysqli_query($con, $item_query);
        }
        
        // Store order in session for confirmation page
        $_SESSION['order'] = array(
            'order_number' => $order_number,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'phone' => $phone,
            'state'=> $state,
            'city' => $city,
            'address' => $address,
            'email' => $email,
            'payment_method' => $payment_method,
            'subtotal' => $subtotal,
            'delivery_fee' => $delivery_fee,
            'total_amount' => $total_amount,
            'items' => $_SESSION['cart']
        );
        
        // Clear cart
        unset($_SESSION['cart']);
        
        // Redirect to order confirmation
        header("Location: order-confirmation.php");
        exit();
    } else {
        $error = "Order failed: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | BookLy</title>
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
        
        .checkout-container {
            max-width: 1200px;
            margin: 30px auto;
        }
        
        .checkout-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .checkout-header {
            background: linear-gradient(135deg, #07376e, #0a4a8a);
            color: white;
            padding: 20px 30px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #07376e;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #FF7F00;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #FF7F00;
            box-shadow: 0 0 0 0.2rem rgba(255,127,0,0.25);
        }
        
        .payment-option {
            border: 2px solid #eee;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .payment-option:hover {
            border-color: #FF7F00;
            background: #fff8f0;
        }
        
        .payment-option.selected {
            border-color: #FF7F00;
            background: #fff8f0;
        }
        
        .payment-option input {
            margin-right: 10px;
        }
        
        .order-summary {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .summary-total {
            font-size: 22px;
            font-weight: 800;
            color: #FF7F00;
        }
        
        .btn-place-order {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 15px;
            font-size: 18px;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            width: 100%;
            transition: all 0.3s;
        }
        
        .btn-place-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(40,167,69,0.3);
        }
        
        .cart-item-mini {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .checkout-container {
                margin: 15px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-2" href="userheaderindex.php">
            <span style="color:#07376e">Book</span><span style="color:#FF7F00">Ly</span>
        </a>
        <a href="billfile.php" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Back to Cart
        </a>
    </div>
</nav>

<div class="container checkout-container">
    <div class="checkout-card">
        <div class="checkout-header">
            <h2><i class="bi bi-credit-card"></i> Checkout</h2>
            <p class="mb-0">Complete your order information</p>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger m-3"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="row g-0">
            <!-- Left Side - Form -->
            <div class="col-md-7 p-4">
                <form method="POST" id="checkoutForm">
                    <div class="section-title">
                        <i class="bi bi-person"></i> Shipping Information
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name" class="form-control" required placeholder="Enter first name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" class="form-control" required placeholder="Enter last name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone" class="form-control" required placeholder="03XXXXXXXXX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required placeholder="your@email.com" value="<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>">
                        </div>
                        <div class="col-md-6">
                             <label class="form-label">State *</label>
                            <input type="text" name="state" class="form-control" required placeholder="Enter your state">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City *</label>
                            <select name="city" class="form-select" required>
                                <option value="">Select City</option>
                                <option value="Karachi">Karachi</option>
                                <option value="Lahore">Lahore</option>
                                <option value="Islamabad">Islamabad</option>
                                <option value="Rawalpindi">Rawalpindi</option>
                                <option value="Faisalabad">Faisalabad</option>
                                <option value="Multan">Multan</option>
                                <option value="Peshawar">Peshawar</option>
                                <option value="Quetta">Quetta</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Complete Address *</label>
                            <textarea name="address" class="form-control" rows="3" required placeholder="House #, Street, Area, Landmark"></textarea>
                        </div>
                    </div>
                    
                    <div class="section-title mt-4">
                        <i class="bi bi-wallet2"></i> Payment Method
                    </div>
                    
                    <div class="payment-option" onclick="selectPayment('credit_card')">
                        <input type="radio" name="payment_method" value="credit_card" id="credit_card" required>
                        <label for="credit_card" class="fw-bold">
                            <i class="bi bi-credit-card"></i> Credit / Debit Card
                        </label>
                        <div class="text-muted small mt-1">Visa, MasterCard, UnionPay</div>
                    </div>
                    
                    <div class="payment-option" onclick="selectPayment('jazzcash')">
                        <input type="radio" name="payment_method" value="jazzcash" id="jazzcash">
                        <label for="jazzcash" class="fw-bold">
                            <i class="bi bi-phone"></i> JazzCash / Easypaisa
                        </label>
                        <div class="text-muted small mt-1">Mobile account payment</div>
                    </div>
                    
                    <div class="payment-option" onclick="selectPayment('cod')">
                        <input type="radio" name="payment_method" value="cod" id="cod">
                        <label for="cod" class="fw-bold">
                            <i class="bi bi-cash-stack"></i> Cash on Delivery (COD)
                        </label>
                        <div class="text-muted small mt-1">Extra Rs. 250 delivery charges</div>
                    </div>
                </form>
            </div>
            
            <!-- Right Side - Order Summary -->
            <div class="col-md-5 p-4" style="background: #f8f9fa;">
                <div class="section-title">
                    <i class="bi bi-cart3"></i> Your Order
                </div>
                
                <div class="order-summary">
                    <?php foreach($_SESSION['cart'] as $item): ?>
                    <div class="cart-item-mini">
                        <span><?php echo $item['name']; ?> <span class="text-muted">x<?php echo $item['qty']; ?></span></span>
                        <span>Rs. <?php echo number_format($item['price'] * $item['qty']); ?></span>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rs. <?php echo number_format($subtotal); ?></span>
                    </div>
                    
                    <div class="summary-row" id="codFeeRow" style="display: none;">
                        <span>COD Delivery Fee</span>
                        <span class="text-danger">Rs. <?php echo number_format($cod_fee); ?></span>
                    </div>
                    
                    <div class="summary-row border-0">
                        <span class="fs-5 fw-bold">Total</span>
                        <span class="summary-total" id="totalAmount">Rs. <?php echo number_format($subtotal); ?></span>
                    </div>
                </div>
                
                <button type="submit" form="checkoutForm" name="place_order" class="btn-place-order mt-3">
                    <i class="bi bi-check-circle"></i> Place Order
                </button>
                
                <p class="text-muted small text-center mt-3">
                    <i class="bi bi-shield-check"></i> Your information is secure
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function selectPayment(method) {
    document.getElementById(method).checked = true;
    
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.classList.remove('selected');
    });
    
    // Tarmeem kiya gaya tariqa taake click event sahi chalay
    const activeOption = document.getElementById(method).closest('.payment-option');
    if(activeOption) activeOption.classList.add('selected');
    
    const codFeeRow = document.getElementById('codFeeRow');
    const totalAmount = document.getElementById('totalAmount');
    const subtotal = <?php echo $subtotal; ?>;
    const codFee = <?php echo $cod_fee; ?>;
    
    if(method === 'cod') {
        codFeeRow.style.display = 'flex';
        totalAmount.innerHTML = 'Rs. ' + (subtotal + codFee).toLocaleString();
    } else {
        codFeeRow.style.display = 'none';
        totalAmount.innerHTML = 'Rs. ' + subtotal.toLocaleString();
    }
}

// Default select COD
selectPayment('cod');
</script>

</body>
</html>