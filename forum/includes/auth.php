<?php

session_start();

if (
    !isset($_SESSION["loggedin"], $_SESSION["id"])
    || $_SESSION["loggedin"] !== true
) {
    header("Location: ../login.php");
    exit;
}

if (
    filter_var($_SESSION["id"], FILTER_VALIDATE_INT) === false
    || (int) $_SESSION["id"] < 1
) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_SESSION["forum_csrf_token"])) {
    $_SESSION["forum_csrf_token"] = bin2hex(random_bytes(32));
}
