<?php
require '../views/header.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
switch ($path) {
    case '/':
        require __DIR__ . '/../views/landing-view.php';
        break;
    case '/signin':
        require __DIR__ . '/../controllers/signin.php';
        break;
    case '/register':
        require __DIR__ . '/../controllers/register.php';
        break;
    default:
        http_response_code(404);
        echo 'Page not found';
        break;
}

require '../views/footer.php'
?>