<?php

/**
 * Ensures the current visitor is authenticated; otherwise redirects to the specified route.
 *
 * @param string $redirectTo Target URL path for unauthenticated users.
 * @return void
 */

function requireLogin(string $redirectTo = '/signin'): void
{
    if (!isset($_SESSION['lib_user'])) {
        header('Location: ' . $redirectTo);
        exit;
    }
}

/**
 * Restricts route access to a specific role ID, rendering a 403 Forbidden page if unauthorized.
 *
 * @param int $allowedRoleId Required role identifier (1 for Librarian, 2 for Member).
 * @return void
 */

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