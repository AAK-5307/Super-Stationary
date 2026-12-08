    <?php
        
        $page_title = 'Post Comment';
        include('includes/header.html');

        echo'<form action="post_action.php" method="POST" accept-charset="utf-8">
        <p>Topic:<br>
        <input name="topic" type="text" size="64"></p>
        <p>Comment:<br>
        <textarea name="comments" rows="5" cols="50"></textarea></p>
        <p><input type="submit" value="Submit"></p>
        </form>';

        include('includes/footer.html');
        ?>
