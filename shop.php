<?php
    require_once __DIR__ . '/includes/shop-auth.php';

    $page_title = 'Shop';
    include __DIR__ . '/includes/header.php';

    require_once __DIR__ . '/config.php';

    $r = mysqli_query($link, 'SELECT * FROM shop');

    echo '<main class="flex-shrink-0">
        <h2>Browse our range of stationery</h2>';

    if ($r === false) {
        error_log('Shop items could not be loaded: ' . mysqli_error($link));
        http_response_code(500);
        echo '<p role="alert">Shop items could not be loaded. Please try again later.</p>';
    } elseif (mysqli_num_rows($r) > 0) {
        echo '<div class="row">';

        while ($row = mysqli_fetch_assoc($r)) {
            $item_id = (int) $row['item_id'];
            echo '<article class="col-sm">
                <img src="' . htmlspecialchars($row['item_img'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" alt="">
                <h3>' . htmlspecialchars($row['item_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h3>
                <p>' . htmlspecialchars($row['item_desc'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>
                <p>£' . htmlspecialchars($row['item_price'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>
                <a href="added.php?id=' . $item_id . '" class="btn btn-primary">Add to Cart</a>
            </article>';
        }

        echo '</div><p><a href="cart.php" class="btn btn-warning">View Cart</a></p>';
        mysqli_free_result($r);
    } else {
        echo '<p>There are currently no items in this shop.</p>';
    }

    echo '</main>';
    mysqli_close($link);
    include __DIR__ . '/includes/footer.php';
?>