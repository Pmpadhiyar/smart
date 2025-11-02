<?php
session_start();
require_once '../includes/db_connect.php';

// अगर already logged in है, dashboard redirect करो
if(isset($_SESSION['admin_id'])){
    header("Location: dashboard.php");
    exit;
}

$error = '';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Admin check
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    $admin = $stmt->fetch();

    // NOTE: Plain-text comparison (for local testing ONLY)
    if($admin && $password === $admin['password_hash']){
        // Success login
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - PM Smart</title>
<style>
body {font-family: Arial; background: #f5f5f5;}
.login-container {width: 350px; margin: 100px auto; padding: 30px; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
h2 {text-align: center;}
input[type=text], input[type=password] {width: 100%; padding: 10px; margin: 10px 0;}
input[type=submit] {width: 100%; padding: 10px; background: #007BFF; color: #fff; border: none; cursor: pointer;}
.error {color: red; text-align: center;}
</style>
</head>
<body>
<div class="login-container">
    <h2>Admin Login</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="login" value="Login">
    </form>
</div>
</body>
</html>
