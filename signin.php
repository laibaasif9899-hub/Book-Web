<?php
session_start();
include 'config.php';

// Handle Sign Up
if(isset($_POST['signup'])) {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    
    $check_query = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
    $check_result = mysqli_query($con, $check_query);
    
    if(mysqli_num_rows($check_result) > 0) {
        $_SESSION['toast_message'] = "Username or Email already exists!";
        $_SESSION['toast_type'] = "error";
        header("Location: signin.php");
        exit();
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (username, email, password, full_name) 
              VALUES ('$username', '$email', '$hashed_password', '$full_name')";
    
    if(mysqli_query($con, $query)) {
        $_SESSION['user_name'] = $full_name;
        $_SESSION['user_id'] = mysqli_insert_id($con);
        $_SESSION['toast_message'] = "Welcome $full_name! Account created!";
        $_SESSION['toast_type'] = "success";
        header("Location: userheaderindex.php");
        exit();
    } else {
        $_SESSION['toast_message'] = "Signup failed!";
        $_SESSION['toast_type'] = "error";
        header("Location: signin.php");
        exit();
    }
}

// Handle Sign In
if(isset($_POST['signin'])) {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
    $result = mysqli_query($con, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['toast_message'] = "Welcome back, {$user['full_name']}!";
            $_SESSION['toast_type'] = "success";
            header("Location: userheaderindex.php");
            exit();
        } else {
            $_SESSION['toast_message'] = "Wrong password!";
            $_SESSION['toast_type'] = "error";
            header("Location: signin.php");
            exit();
        }
    } else {
        $_SESSION['toast_message'] = "User not found! Please sign up.";
        $_SESSION['toast_type'] = "error";
        header("Location: signin.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign In - BookLy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header text-center">
                    <h3>BookLy</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <h5>Sign In</h5>
                        <input type="text" name="username" class="form-control mb-2" placeholder="Username or Email" required>
                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                        <button type="submit" name="signin" class="btn btn-primary w-100">Sign In</button>
                    </form>
                    <hr>
                    <form method="POST">
                        <h5>Create Account</h5>
                        <input type="text" name="full_name" class="form-control mb-2" placeholder="Full Name" required>
                        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                        <button type="submit" name="signup" class="btn btn-success w-100">Sign Up</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>