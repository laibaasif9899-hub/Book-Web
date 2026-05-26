<?php

if(isset($_POST['submit'])){

    include 'config.php';

    $product_name = $_POST['pname'];
    $product_price = $_POST['price'];
    $product_category = $_POST['pages'];
    
    $img_loc = $_FILES['pimg']['tmp_name'];
    $img_name = $_FILES['pimg']['name']; 
    $img_dest = "upload/" . $img_name;

    move_uploaded_file($img_loc,"upload/" . $img_name );

    // INSERT QUERY (Theek ki hui)
    // Query mein wahi variables rakhein jo columns ke mutabiq hon
    mysqli_query($con, "INSERT INTO `ecommerce`(`pname`, `price`, `pimg`, `pages`) 
                        VALUES ('$product_name', '$product_price', '$img_name', '$product_category')");

     mysqli_close($con); 

  
    header("Location: Megaproductpage.php");
    

    exit();                   

}

?>

