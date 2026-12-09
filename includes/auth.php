
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /BERRY_BOX/login.php");
        exit;
    }
}

function requireRole($role) {
    requireLogin();

    if ($_SESSION['user_role'] !== $role) {
        header("Location: /BERRY_BOX/index.php");
        exit;
    }
}

function redirectByRole() {

    if (!isLoggedIn()) {
        header("Location: /BERRY_BOX/login.php");
        exit;
    }

    switch ($_SESSION['user_role']) {

        case 'admin':
            header("Location: /BERRY_BOX/app/admin/index.php");
            break;

        case 'manager':
            header("Location: /BERRY_BOX/app/manager/index.php");
            break;

        case 'customer':
            header("Location: /BERRY_BOX/app/users/index.php");
            break;

        default:
            header("Location: /BERRY_BOX/login.php");
    }

    exit;
}
