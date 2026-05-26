<?php
include 'config.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get image name first
    $query = "SELECT pimg FROM ecommerce WHERE id = $id";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    
    // Delete image from folder
    if($row['pimg'] && file_exists('upload/' . $row['pimg'])) {
        unlink('upload/' . $row['pimg']);
    }
    
    // Delete from database
    $delete = "DELETE FROM ecommerce WHERE id = $id";
    
    if(mysqli_query($con, $delete)) {
        echo "<script>alert('Product deleted successfully!'); window.location.href='Megaproductpage.php';</script>";
    } else {
        echo "<script>alert('Delete failed!'); window.location.href='Megaproductpage.php';</script>";
    }
} else {
    header('Location: Megaproductpage.php');
}
?>