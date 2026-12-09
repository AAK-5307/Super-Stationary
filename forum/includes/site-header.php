<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="../styles/index.css">
    <link rel="stylesheet" href="../styles/forum.css">
    <link rel="icon" href="../imgs/favicon.ico" type="image/x-icon">
</head>
<body>
<div class="container">
    <header class="site-header">
        <a class="brand" href="../index.html">Super Stationery</a>
        <h1 class="title"><?php echo htmlspecialchars($page_heading, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="subtitle"><?php echo htmlspecialchars($page_subtitle, ENT_QUOTES, 'UTF-8'); ?></p>
    </header>
    <nav class="nav" aria-label="Main navigation">
        <a class="nav-item" href="../index.html">Home</a>
        <a class="nav-item" href="../pages/about.html">About</a>
        <a class="nav-item" href="../pages/product.html">Products</a>
        <a class="nav-item" href="../pages/booking.html">Workshops</a>
        <a class="nav-item" href="../pages/contact.html">Contact</a>
        <a class="nav-item" href="../pages/feedback.html">Feedback</a>
        <a class="nav-item" href="../shop.php">Shop</a>
        <a class="nav-item active" href="forum.php" aria-current="page">Forum</a>
        <a class="nav-item" href="../welcome.php">Account</a>
        <a class="nav-item" href="../logout.php">Sign out</a>
    </nav>
