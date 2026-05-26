<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = (int)$_GET['id'];
$action = $_GET['action'];

if($action == 'add') {
    $check = mysqli_query($con, "SELECT * FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");
    if(mysqli_num_rows($check) == 0) {
        mysqli_query($con, "INSERT INTO wishlist (user_id, product_id) VALUES ($user_id, $product_id)");
        $_SESSION['toast_message'] = "Added to wishlist! ❤️";
    } else {
        $_SESSION['toast_message'] = "Already in wishlist!";
    }
} elseif($action == 'remove') {
    mysqli_query($con, "DELETE FROM wishlist WHERE user_id=$user_id AND product_id=$product_id");
    $_SESSION['toast_message'] = "Removed from wishlist!";
}

$_SESSION['toast_type'] = "success";
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>