<?php

session_start();
 

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles/auth.css">
    <link rel="icon" href="imgs/favicon.ico" type="image/x-icon">
    <title>Your account | Super Stationery</title>
</head>
<body class="auth-page">
    <div class="wrapper">
        <a class="auth-brand" href="index.html">Super Stationery</a>
        <h1>You are logged in as, <?php echo htmlspecialchars(ucfirst(strtolower($_SESSION["username"])), ENT_QUOTES, 'UTF-8'); ?>.</h1>
        <p>Welcome to your Super Stationery account.</p>
        <div class="auth-actions">
            <a href="shop.php" class="btn btn-primary">Go to the shop</a>
            <a href="active-session.php" class="btn btn-primary">Start Active Session</a>
            <a href="reset-password.php" class="btn btn-warning">Reset your password</a><br>
            <a href="logout.php" class="btn btn-danger">Sign out</a>
        </div>
        <a class="auth-back" href="index.html">Back to home</a>
    </div>
</body>
</html>
