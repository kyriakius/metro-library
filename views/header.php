<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$user = $_SESSION['lib_user'] ?? null;
$username = $user['username'] ?? '';
$avatar = $user['avatar'] ?? null;
$initial = $username !== '' ? mb_strtoupper(mb_substr($username, 0, 1)) : '?';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Metro Library</title>
  <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600&display=swap"
    rel="stylesheet">

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/custom.css?v=<?= filemtime(__DIR__ . '/../public/css/custom.css') ?>">

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.4/dist/leaflet.css"
    integrity="sha256-AWTc12F4bU4GqRtfkaV/Tgn6ZxlRNjBJnTsXVNtP4XM=" crossorigin="anonymous">
</head>

<body class="d-flex flex-column min-vh-100">
  <header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="/">Metro Library</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#libraryNav"
          aria-controls="libraryNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="libraryNav">
          <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
            <?php if ($user): ?>
              <li class="nav-item">
                <a class="nav-link py-2 <?= $currentPath === '/books' ? 'active' : '' ?>" href="/books">
                  Browse Catalog
                </a>
              </li>
            <?php endif; ?>
            <?php if ($user): ?>
              <li class="nav-item">
                <a class="nav-link py-2 <?= $currentPath === '/dashboard' ? 'active' : '' ?>" href="/dashboard">
                  My Dashboard
                </a>
              </li>

              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 py-2" href="#" id="userMenu"
                  role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  <?php if (!empty($avatar)): ?>
                    <img src="<?= htmlspecialchars($avatar, ENT_QUOTES, 'UTF-8') ?>"
                      alt="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" width="32" height="32"
                      class="nav-avatar">
                  <?php else: ?>
                    <span class="nav-avatar" aria-hidden="true">
                      <?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                  <?php endif; ?>
                  <span class="fw-medium"><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userMenu">
                  <li><a class="dropdown-item" href="/dashboard">My Dashboard</a></li>
                  <li>
                    <hr class="dropdown-divider">
                  </li>
                  <li><a class="dropdown-item text-danger" href="/signout">Sign Out</a></li>
                </ul>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a class="nav-link py-2 <?= $currentPath === '/signin' ? 'active' : '' ?>" href="/signin">
                  Sign In
                </a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>