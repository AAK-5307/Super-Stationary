<?php
    require_once __DIR__ . '/includes/shop-auth.php';

    $page_title = 'Checkout';
    include __DIR__ . '/includes/header.php';

    echo'<main class="flex-shrink-0">
    <div class="container">';

    if(isset($_GET['total']) && ($_GET['total'] > 0) && (!empty($_SESSION['cart'])))
    {
        require_once __DIR__ . '/config.php';

        $q = "INSERT INTO orders (total, order_date) VALUES (".$_GET['total'].", NOW())";
        $r = mysqli_query($link, $q);


        $order_id = mysqli_insert_id($link);

        $q = "SELECT * FROM shop WHERE item_id IN (";
        foreach($_SESSION['cart'] as $id => $value)
        {$q.=$id.',';}
        $q = substr($q, 0, -1).') ORDER BY item_id ASC';
        $r = mysqli_query($link, $q);

        while($row = mysqli_fetch_array($r, MYSQLI_ASSOC))
        {
            $query = "INSERT INTO order_contents (order_id, item_id, quantity, price) VALUES ($order_id, ".$row['item_id'].",".
            $_SESSION['cart'][$row['item_id']]['quantity'].",".
            $_SESSION['cart'][$row['item_id']]['price'].")";

            $result = mysqli_query($link, $query);
        }
        
        mysqli_close($link);

        echo"<h3>Thanks for your order.<br>Your order number is #".$order_id."</h3><br><br>";
        $_SESSION['cart'] = NULL;

    }
    else
    {
        echo'<br><br><h3>There are no items in your cart.</h3>
        <br><br><br>';
    }

    echo'
    <img src="imgs/stationary.png" class="img-fluid" alt="Stationery arranged on a desk">
    <br><br><br><br>
    <p><a href = "shop.php"><button type="button" class="btn btn-secondary">Shop</button></a>
    <br><br><br><br><br></div></main>';
    include __DIR__ . '/includes/footer.php';
?>