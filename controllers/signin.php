<?php
require_once __DIR__ . '/../models/user.php';

if (isset($_SESSION['lib_user'])) {
    header('Location: /');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $user = User::signin($_POST['username'], $_POST['password']);
    if ($user) {
        $_SESSION['lib_user'] = $user;
        header('Location: /');
        exit;
    }
    $error = 'Invalid username or password.';
}

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/signin-view.php';
require __DIR__ . '/../views/footer.php';