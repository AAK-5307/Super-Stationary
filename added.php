<?php
    require_once __DIR__ . '/includes/shop-auth.php';

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id === false || $id === null || $id < 1) {
        header('Location: shop.php');
        exit;
    }

    $page_title = 'Cart Addition';
    include __DIR__ . '/includes/header.php';

    require_once __DIR__ . '/config.php';

    echo'<main class="flex-shrink-0">
        <div class="container">
        <h2>Just to let you know...</h2>';

    $q = "SELECT * FROM shop WHERE item_id = $id";
    $r = mysqli_query($link, $q);
    if(mysqli_num_rows($r)==1)
    {
        $row = mysqli_fetch_array($r, MYSQLI_ASSOC);
        
        if(isset($_SESSION['cart'][$id]))
        {
            $_SESSION['cart'][$id]['quantity']++;
            echo'<p>Another '.$row["item_name"].
            ' has been added to your cart.</p>';
        }
        else
        {
            $_SESSION['cart'][$id]=array ('quantity' => 1, 'price' => $row['item_price']);
            echo'<h4>A '.$row["item_name"].
            ' has been added to your cart.</h4><br>';
        }
        mysqli_close($link);
    }

    echo'<p><a href="cart.php"><button type="button" class="btn btn-warning">View Cart</button></a>
    <a href="shop.php"><button type="button" class="btn btn-secondary">Shop</button></a><br><br><br>

    <img src="imgs/stationary.png" class="img-fluid" alt="Stationery arranged on a desk"><br><br><br><br>
    </div></main>';

    include __DIR__ . '/includes/footer.php';
?>