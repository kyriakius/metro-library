<?php
require_once __DIR__ . '/../models/user.php';

if (isset($_SESSION['lib_user'])) {
    header('Location: /dashboard');
    exit;
}

const MEMBER_REG_CODE    = 'MEMB2026';
const LIBRARIAN_REG_CODE = 'LIBR2026';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username        = trim($_POST['username'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role            = $_POST['role'] ?? '';
    $code            = trim($_POST['code'] ?? '');

    // 1. Validate required fields & formats
    if ($username === '' || !preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $error = 'Username must be 3–20 characters (letters, numbers, or underscores).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $password)) {
        $error = 'Password must be at least 8 characters and include a letter and a number.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['member', 'librarian'], true)) {
        $error = 'Please select a valid role.';
    } else {
        // 2. Verify role-specific registration code using timing-safe comparison
        $expectedCode = ($role === 'librarian') ? LIBRARIAN_REG_CODE : MEMBER_REG_CODE;

        if (!hash_equals($expectedCode, $code)) {
            $error = 'Invalid registration code for the selected role.';
        } else {
            // 3. Create account
            $user_type = ($role === 'librarian') ? 1 : 2;
            $lib_user  = new User($username, $password, $email, $user_type);

            if ($lib_user->signup()) {
                header('Location: /signin');
                exit;
            }

            $error = 'Username or email is already taken.';
        }
    }
}

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/register-view.php';
require __DIR__ . '/../views/footer.php';