<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?> | Super Stationery</title>
    <link rel="stylesheet" href="styles/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="icon" href="imgs/favicon.ico" type="image/x-icon">
</head>
<body>
<div class="container">
    <header class="site-header">
        <a class="brand" href="index.html">Super Stationery</a>
        <h1 class="title"><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></h1>
    </header>
    <nav class="nav" aria-label="Main navigation">
        <a class="nav-item" href="index.html">Home</a>
        <a class="nav-item" href="pages/about.html">About</a>
        <a class="nav-item" href="pages/product.html">Products</a>
        <a class="nav-item" href="pages/booking.html">Workshops</a>
        <a class="nav-item" href="pages/contact.html">Contact</a>
        <a class="nav-item" href="pages/feedback.html">Feedback</a>
        <a class="nav-item" href="shop.php" aria-current="page">Shop</a>
        <a class="nav-item" href="cart.php">Cart</a>
        <a class="nav-item" href="forum/forum.php">Forum</a>
        <a class="nav-item" href="welcome.php">Account</a>
        <a class="nav-item" href="logout.php">Sign out</a>
    </nav>
