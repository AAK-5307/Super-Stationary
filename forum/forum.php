<?php

    require_once "config_forum.php";

    $q = "SELECT * FROM forumsingle";

    $r = mysqli_query($link, $q);

    if(mysqli_num_rows($r) > 0)
    {
        echo '<table class="table"><tr><th>Posted by:</th><th>Topic</th><th>Comment</th></tr>';

        // Loop through each row in the result set
        while($row = mysqli_fetch_array($r, MYSQLI_ASSOC))
        {
            echo '<tr>
            <td>' . $row['post_date'] . '</td>
            <td>' . $row['topic'] . '</td>
            <td>' . $row['comments'] . '</td>
            </tr>';
        }
        echo '</table>';        
    }
    else
    {
        echo '<p>There are currently no messages</p>';
    }   

    mysqli_close($link);