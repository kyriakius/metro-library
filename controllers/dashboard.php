<?php
require_once __DIR__ . '/../models/database.php';

if (!isset($_SESSION['lib_user'])) {
    header('Location: /signin');
    exit;
}

$user        = $_SESSION['lib_user'];
$userId      = (int) $user['user_id'];
$username    = $user['username'];
$avatar      = $user['avatar'] ?? null;
$isLibrarian = ((int) $user['role_id'] === 1);
$initial     = $username !== '' ? mb_strtoupper(mb_substr($username, 0, 1)) : '?';

$db   = getDb();
$stmt = $db->prepare('SELECT email FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $userId);
$stmt->execute();
$row   = $stmt->get_result()->fetch_assoc();
$email = $row['email'] ?? '';

$uploadErrors = [
    'upload' => 'Upload failed or the file exceeds the 2 MB limit.',
    'type'   => 'Invalid image format. Please choose a JPG, PNG, or WebP file.',
];
$error = isset($_GET['error']) ? ($uploadErrors[$_GET['error']] ?? null) : null;

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/dashboard-view.php';
require __DIR__ . '/../views/footer.php';