
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /berrybox/login.php");
        exit;
    }
}

function requireRole($role) {
    requireLogin();

    if ($_SESSION['user_role'] !== $role) {
        header("Location: /berrybox/index.php");
        exit;
    }
}

function redirectByRole() {

    if (!isLoggedIn()) {
        header("Location: /berrybox/login.php");
        exit;
    }

    switch ($_SESSION['user_role']) {

        case 'admin':
            header("Location: /berrybox/app/admin/index.php");
            break;

        case 'manager':
            header("Location: /berrybox/app/manager/index.php");
            break;

        case 'customer':
            header("Location: /berrybox/app/users/index.php");
            break;

        default:
            header("Location: /berrybox/login.php");
    }

    exit;
}
