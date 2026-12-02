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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/auth.css">
    <link rel="icon" href="imgs/favicon.ico" type="image/x-icon">
    <title>Your account | Super Stationery</title>
</head>
<body class="auth-page">
    <div class="wrapper">
        <a class="auth-brand" href="index.html">Super Stationery</a>
        <h1>Hi, <?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8') ?>.</h1>
    </div>
</body>
</html>