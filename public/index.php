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
        requireLogin('/signin');
        require __DIR__ . '/../controllers/books.php';
        break;

    // Member-only routes (user_type_id = 2)
    case '/reserve':
        requireRole(2);
        require __DIR__ . '/../views/placeholder-view.php';
        break;
    case '/my-reservations':
        requireRole(2);
        require __DIR__ . '/../views/placeholder-view.php';
        break;
    case '/my-loans':
        requireRole(2);
        require __DIR__ . '/../views/placeholder-view.php';
        break;
    case '/history':
        requireRole(2);
        require __DIR__ . '/../views/placeholder-view.php';
        break;

    // Librarian-only routes (user_type_id = 1)
    case '/manage-books':
        requireRole(1);
        require __DIR__ . '/../views/placeholder-view.php';
        break;
    case '/manage-reservations':
        requireRole(1);
        require __DIR__ . '/../views/placeholder-view.php';
        break;
    case '/manage-loans':
        requireRole(1);
        require __DIR__ . '/../views/placeholder-view.php';
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/../views/header.php';
        echo 
        '<main class="flex-grow-1 d-flex align-items-center">
            <section class="container my-5" style="max-width: 500px;">
                <div class="card shadow-sm text-center p-4 p-md-5">
                    <p class="text-secondary mb-4">
                        Page not found
                    </p>
                    <div>
                        <a href="/dashboard" class="btn btn-primary btn-sm">Back to Dashboard</a>
                    </div>
                </div>
            </section>
        </main>';
        require __DIR__ . '/../views/footer.php';
        break;
}