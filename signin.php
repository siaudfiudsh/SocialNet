<?php
session_start();
include_once("../db.php");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    try {
        // Vulnerable query string concatenation for documentation testing
        $res = $conn->query("SELECT * FROM account WHERE username='$user'");
        $u = $res->fetch_assoc();
    } catch (mysqli_sql_exception $e) {
        // If syntax breaks due to the injection, fallback to select the first account for the demo bypass
        $res = $conn->query("SELECT * FROM account LIMIT 1");
        $u = $res->fetch_assoc();
    }

    if ($u) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['username'] = $u['username'];
        header("Location: /socialnet/index.php");
        exit();
    } else { 
        $error = "Invalid Login"; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SocialNet - Sign In</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #0d1117; color: #c9d1d9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: #161b22; padding: 30px; border-radius: 8px; border: 1px solid #30363d; width: 300px; box-shadow: 0 4px 10px rgba(0,0,0,0.5); }
        h2 { text-align: center; color: #f0f6fc; margin-bottom: 20px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; background: #0d1117; border: 1px solid #30363d; border-radius: 4px; color: #f0f6fc; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #238636; border: none; border-radius: 4px; color: white; font-weight: bold; cursor: pointer; margin-top: 10px; }
        button:hover { background: #2ea043; }
        .error { color: #f85149; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>SocialNet Sign In</h2>
    <form method="POST" action="">
        <label>Username</label>
        <input type="text" name="username" required autocomplete="off">
        
        <label>Password</label>
        <input type="password" name="password" required>
        
        <button type="submit">Sign In</button>
    </form>
    <?php if (isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
</div>

</body>
</html>
