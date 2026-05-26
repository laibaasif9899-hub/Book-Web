<?php
session_start();
include 'config.php';

// Redirect if no order
if(!isset($_SESSION['order'])) {
    header("Location: userheaderindex.php");
    exit();
}

$order = $_SESSION['order'];
unset($_SESSION['order']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation | BookLy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }
        .confirmation-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
            text-align: center;
        }
        .success-icon {
            font-size: 80px;
            color: #28a745;
        }
        .order-number {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 10px;
            font-family: monospace;
            font-size: 18px;
        }
        .btn-shop {
            background: linear-gradient(135deg, #FF7F00, #e67200);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="confirmation-card">
        <i class="bi bi-check-circle-fill success-icon"></i>
        <h2 class="mt-3">Order Confirmed! 🎉</h2>
        <p>Thank you for shopping with BookLy</p>
        
        <div class="order-number mt-3">
            <strong>Order #:</strong> <?php echo $order['order_number']; ?>
        </div>
        
        <div class="text-start mt-4">
            <h5>Order Summary:</h5>
            <p><strong>Name:</strong> <?php echo $order['first_name'] . ' ' . $order['last_name']; ?></p>
            <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
              <p><strong>state</strong> <?php echo $order['state']; ?></p>
            <p><strong>Address:</strong> <?php echo $order['address'] . ', ' . $order['city']; ?></p>
            <p><strong>Payment:</strong> <?php echo ucfirst($order['payment_method']); ?></p>
            <hr>
            <p><strong>Total Amount:</strong> Rs. <?php echo number_format($order['grand_total']); ?></p>
        </div>
        
        <a href="userheaderindex.php" class="btn-shop mt-4 d-inline-block">
            <i class="bi bi-book"></i> Continue Shopping
        </a>
    </div>
</div>
</body>
</html>