<?php
require_once __DIR__ . '/../models/user.php';

if (isset($_SESSION['lib_user'])) {
    header('Location: /');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'], $_POST['email'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    switch ($_POST['role'] ?? '') {
        case 'librarian':
            $user_type = 1;
            break;
        case 'member':
        default:
            $user_type = 2;
            break;
    }

    $lib_user = new User($username, $password, $email, $user_type);

    if ($lib_user->signup()) {
        header('Location: /signin');
        exit;
    }

    $error = 'Username or email is already taken.';
}

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/register-view.php';
require __DIR__ . '/../views/footer.php';