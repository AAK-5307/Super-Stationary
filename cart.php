<?php
    require_once __DIR__ . '/includes/shop-auth.php';

    $page_title = 'Cart';
    include __DIR__ . '/includes/header.php';

    if($_SERVER['REQUEST_METHOD']=='POST')
    {
        foreach($_POST['qty'] as $item_id => $item_qty)
        {
            $id = (int)$item_id;
            $qty = (int)$item_qty;

            if($qty == 0)
            {
                unset($_SESSION['cart'][$id]);
            }
            elseif($qty > 0)
            {
                $_SESSION['cart'][$id]['quantity'] = $qty;
            }
        }
    }

    $total = 0;

    if(!empty($_SESSION['cart']))
    {
        require_once __DIR__ . '/config.php';

        $q = "SELECT * FROM shop WHERE item_id IN (";
        foreach ($_SESSION['cart'] as $id => $value) 
        {
            $q .= $id.',';
        }
        $q = substr($q, 0, -1).') ORDER BY item_id ASC';
        $r = mysqli_query($link, $q);

        echo'<main class="flex-shrink-0">
        <div class="container">
        
        <h1>Shopping Cart</h1>
        <img src="imgs/stationary.png" class="img-fluid" alt="Stationery arranged on a desk">';

        echo'<br><br><form action = "cart.php" method = "POST">
        <table class = "table">
        <tr scope="col"><thead colspan="5">Items in your cart:</thead></tr><tr scope="col">';

        while ($row = mysqli_fetch_array($r, MYSQLI_ASSOC))
        {
            $subtotal = $_SESSION['cart'][$row['item_id']]['quantity']*$_SESSION['cart'][$row['item_id']]['price'];
            $total += $subtotal;

            echo"<tr><td>{$row['item_name']}</td>
            <td>{$row['item_desc']}</td>
            <td><input type = \"text\" size = \"3\"
            name=\"qty[{$row['item_id']}]\"
            value=\"{$_SESSION['cart'][$row['item_id']]['quantity']}\">
            </td><td>@{$row['item_price']} = </td>
            <td>".number_format($subtotal, 2)."</td></tr>";
        }

        echo'<tr><td colspan="5">
        Total = '.number_format($total, 2).'</td><tr>
        </table>
        <button type="submit" class="btn btn-secondary">Update My Cart</button>
        
        </form>';

        mysqli_close($link);

    }
    else
    {
        echo'<main class="flex-shrink-0">
             <div class="container">
             <br><h3>Your cart is currently empty.</h3><br><br><br>
             <img src="imgs/stationary.png" class="img-fluid" alt="Stationery arranged on a desk">';
    }

    echo'<br><p><a href="shop.php"><button type="button" class="btn btn-primary">Shop</button></a>
    <a href="checkout.php?total='.$total.'"><button type="button" class="btn btn-warning">Checkout</button></a>
    </div></main>';

    echo'<p><a href="cart.php"></a>
    
    </p><br><br>';
    include __DIR__ . '/includes/footer.php';
?>