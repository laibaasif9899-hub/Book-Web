


<?php
//hey its a page where you first insert your password or username if you come with different use o password it wont let you in ok
$con = mysqli_connect('localhost', 'root', '', 'ecommerce');



$A_name = $_POST['username'];
$A_password = $_POST['userpassword'];


$result = mysqli_query($con, "SELECT * FROM `admin` WHERE username='$A_name' AND userpassword='$A_password' ");

session_start();

if (mysqli_num_rows($result) ) {

  $_SESSION['admin']=$A_name;

    echo "
    <script>
    alert('login successfully');
    window.location.href='../1formproject/megaprojectadmin.php';
    </script>
    ";
}
else {
    echo "
    <script>
    alert('Invalid Username/Password');
    window.location.href='login.php';
    </script>
    ";
}
?>