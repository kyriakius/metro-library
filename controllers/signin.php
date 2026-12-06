<?php
require_once __DIR__ . '/../models/user.php';

if (isset($_SESSION['lib_user'])) {
    header('Location: /dashboard');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['identifier'], $_POST['password'])) {
    $user = User::signin($_POST['identifier'], $_POST['password']);
    if ($user) {
        session_regenerate_id(true);
        $_SESSION['lib_user'] = $user;
        header('Location: /dashboard');
        exit;
    }
    $error = 'Invalid username or password.';
}

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/signin-view.php';
require __DIR__ . '/../views/footer.php';