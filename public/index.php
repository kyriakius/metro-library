<?php
session_start();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($path) {
    case '/':
        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/landing-view.php';
        require __DIR__ . '/../views/footer.php';
        break;
    case '/signin':
        require __DIR__ . '/../controllers/signin.php';
        break;
    case '/register':
        require __DIR__ . '/../controllers/register.php';
        break;
    case '/signout':
        require __DIR__ . '/../controllers/signout.php';
        break;
    default:
        http_response_code(404);
        require __DIR__ . '/../views/header.php';
        echo 'Page not found';
        require __DIR__ . '/../views/footer.php';
        break;
}