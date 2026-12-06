<?php
session_start();
require_once __DIR__ . '/../models/auth.php';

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
    case '/dashboard':
        requireLogin('/signin');
        require __DIR__ . '/../controllers/dashboard.php';
        break;
    case '/upload-avatar':
        requireLogin('/signin');
        require __DIR__ . '/../controllers/upload-avatar.php';
        break;
    case '/books':
        requireLogin('/');
        require __DIR__ . '/../controllers/books.php';
        break;

    // Member-only routes (user_type_id = 2)
    case '/reserve':
        requireRole(2);
        require __DIR__ . '/../controllers/reserve.php';
        break;
    case '/my-reservations':
        requireRole(2);
        require __DIR__ . '/../controllers/my-reservations.php';
        break;
    case '/my-loans':
        requireRole(2);
        require __DIR__ . '/../controllers/my-loans.php';
        break;
    case '/history':
        requireRole(2);
        require __DIR__ . '/../controllers/history.php';
        break;

    // Librarian-only routes (user_type_id = 1)
    case '/manage-books':
        requireRole(1);
        require __DIR__ . '/../controllers/manage-books.php';
        break;
    case '/manage-reservations':
        requireRole(1);
        require __DIR__ . '/../controllers/manage-reservations.php';
        break;
    case '/manage-loans':
        requireRole(1);
        require __DIR__ . '/../controllers/manage-loans.php';
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/../views/header.php';
        echo 'Page not found';
        require __DIR__ . '/../views/footer.php';
        break;
}