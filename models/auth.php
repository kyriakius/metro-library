<?php

function requireLogin(string $redirectTo = '/signin'): void
{
    if (!isset($_SESSION['lib_user'])) {
        header('Location: ' . $redirectTo);
        exit;
    }
}

function requireRole(int $allowedRoleId): void
{
    requireLogin('/signin');

    if ((int) $_SESSION['lib_user']['role_id'] !== $allowedRoleId) {
        http_response_code(403);
        require __DIR__ . '/../views/header.php';
        ?>
        <main class="flex-grow-1 d-flex align-items-center">
            <section class="container my-5" style="max-width: 500px;">
                <div class="card shadow-sm text-center p-4 p-md-5">
                    <h1 class="h3 text-danger mb-2">Forbidden Action</h1>
                    <p class="text-secondary mb-4">
                        You do not have permission to access this page.
                    </p>
                    <div>
                        <a href="/dashboard" class="btn btn-primary btn-sm">Back to Dashboard</a>
                    </div>
                </div>
            </section>
        </main>
        <?php
        require __DIR__ . '/../views/footer.php';
        exit;
    }
}