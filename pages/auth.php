<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin()
{
    requireLogin();

    if (($_SESSION['user']['user_type'] ?? '') !== 'admin') {
        header('Location: index.php');
        exit;
    }
}

function currentUserName()
{
    return $_SESSION['user']['name'] ?? 'User';
}

function currentUserId()
{
    return (int) ($_SESSION['user']['id'] ?? 0);
}

function currentUserType()
{
    return $_SESSION['user']['user_type'] ?? 'user';
}
