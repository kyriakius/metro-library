<?php
require_once __DIR__ . '/../models/user.php';

if (!isset($_SESSION['lib_user']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /signin');
    exit;
}

$file = $_FILES['avatar'] ?? null;
if (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
    header('Location: /dashboard?error=upload');
    exit;
}

$allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
if (!isset($allowed[$mime])) {
    header('Location: /dashboard?error=type');
    exit;
}

$uploadDir = __DIR__ . '/../public/uploads/avatars';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$userId   = $_SESSION['lib_user']['user_id'];
$filename = 'user_' . $userId . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];

if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) {
    $oldAvatar = $_SESSION['lib_user']['avatar'] ?? null;
    if ($oldAvatar && is_file(__DIR__ . '/../public' . $oldAvatar)) {
        unlink(__DIR__ . '/../public' . $oldAvatar);
    }

    $publicPath = '/uploads/avatars/' . $filename;
    User::updateAvatar($userId, $publicPath);
    $_SESSION['lib_user']['avatar'] = $publicPath;
}

header('Location: /dashboard');
exit;