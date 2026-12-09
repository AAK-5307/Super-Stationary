<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (
    !isset($_SESSION['loggedin'], $_SESSION['id'])
    || $_SESSION['loggedin'] !== true
    || filter_var($_SESSION['id'], FILTER_VALIDATE_INT) === false
    || (int) $_SESSION['id'] < 1
) {
    unset($_SESSION['loggedin'], $_SESSION['id'], $_SESSION['username']);
    $_SESSION['shop_login_redirect'] = true;
    header('Location: login.php');
    exit;
}
