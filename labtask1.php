<?php
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['set_cookie'])) {
        $username = htmlspecialchars($_POST['username']);
        setcookie('username', $username, time() + 86400, "/"); // 1 day expiry
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } elseif (isset($_POST['delete_cookie'])) {
        setcookie('username', '', time() - 3600, "/");
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Read existing cookie
$storedUsername = isset($_COOKIE['username']) ? htmlspecialchars($_COOKIE['username']) : null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cookie Handling</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        .box { border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; border-radius: 5px; }
        input, button { padding: 8px; margin: 5px; }
    </style>
</head>
<body>
    <h2>Cookie Management - 'username'</h2>

    <div class="box">
        <h3>Current Cookie Value:</h3>
        <?php if ($storedUsername): ?>
            <p><strong>Username:</strong> <?php echo $storedUsername; ?></p>
        <?php else: ?>
            <p><em>No username cookie set.</em></p>
        <?php endif; ?>
    </div>

    <div class="box">
        <h3>Set Cookie</h3>
        <form method="post">
            <input type="text" name="username" placeholder="Enter username" required>
            <button type="submit" name="set_cookie">Create Cookie</button>
        </form>
    </div>

    <div class="box">
        <h3>Delete Cookie</h3>
        <form method="post">
            <button type="submit" name="delete_cookie">Delete 'username' Cookie</button>
        </form>
    </div>
</body>
</html>