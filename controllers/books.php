<?php
require_once __DIR__ . '/../models/auth.php';
require_once __DIR__ . '/../models/database.php';


$db = getDb();

$search        = trim($_GET['q'] ?? '');
$category      = trim($_GET['category'] ?? '');
$availableOnly = isset($_GET['available']) && $_GET['available'] === '1';

// Fetch distinct categories for the filter dropdown
$categories = [];
$catResult  = $db->query("SELECT DISTINCT category FROM books WHERE category IS NOT NULL AND category != '' AND book_status != 'deleted' ORDER BY category ASC");
if ($catResult) {
    while ($row = $catResult->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}

// Build filtered catalog query using the updated columns
$sql    = "SELECT book_id, isbn, book_title, book_author, category, cover_image, book_status FROM books WHERE book_status != 'deleted'";
$types  = '';
$params = [];

if ($search !== '') {
    $sql     .= ' AND (book_title LIKE ? OR book_author LIKE ? OR isbn LIKE ?)';
    $like     = '%' . $search . '%';
    $types   .= 'sss';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($category !== '') {
    $sql     .= ' AND category = ?';
    $types   .= 's';
    $params[] = $category;
}

if ($availableOnly) {
    $sql .= " AND book_status = 'available'";
}

$sql .= ' ORDER BY book_title ASC';

$stmt = $db->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$user        = $_SESSION['lib_user'] ?? null;
$isLibrarian = $user && ((int) $user['role_id'] === 1);

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/books-view.php';
require __DIR__ . '/../views/footer.php';