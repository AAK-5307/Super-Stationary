<?php
    $page_title = 'Forum';

    include('includes/header.html');

    if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $topic = trim(strip_tags($_POST['topic']));
        $comments = trim(strip_tags($_POST['comments']));

        if(empty($topic))
        {
            echo '<p>Please enter a topic for this post</p>';
        }

        if(empty($comments))
        {
            echo '<p>Please enter a comment for this post</p>';
        }

        if(!empty($topic) && !empty($comments))
        {
            require_once "config_forum.php";

            $q = "INSERT INTO forumsingle
            (topic, comments, post_date) 
            VALUES(
                '".mysqli_real_escape_string($link, $topic)."', 
                '".mysqli_real_escape_string($link, $comments)."', 
                NOW())";

            $r = mysqli_query($link, $q);

            if(mysqli_affected_rows($link) != 1)
            {
                echo '<p>Error</p>' . mysqli_error($link);
            }
            else
            {
                include('forum.php');
            }
        }
    }

    echo '<p><a href="post.php/p>';

    include('includes/footer.html');