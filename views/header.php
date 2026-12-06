<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Metro Library</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600&display=swap"
    rel="stylesheet">

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.4/dist/leaflet.css"
    integrity="sha256-AWTc12F4bU4GqRtfkaV/Tgn6ZxlRNjBJnTsXVNtP4XM=" crossorigin="anonymous">

  <link rel="stylesheet" href="/css/custom.css">
</head>

<body class="d-flex flex-column min-vh-100">
  <header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="/">Metro Library</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#libraryNav"
          aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="libraryNav">
          <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
            <li class="nav-item"><a class="nav-link py-2" href="/books">Books</a></li>
            <li class="nav-item"><a class="nav-link py-2" href="/#hours">Hours &amp; Map</a></li>

            <?php if (isset($_SESSION['lib_user'])): ?>
              <?php if ($_SESSION['lib_user']['role_id'] === 1): ?>
                <li class="nav-item"><a class="nav-link py-2" href="/manage-books">Manage Catalog</a></li>
              <?php else: ?>
                <li class="nav-item"><a class="nav-link py-2" href="/my-loans">My Loans</a></li>
              <?php endif; ?>

              <li class="nav-item">
                <span class="nav-link py-2 text-secondary">
                  Hello, <strong><?= htmlspecialchars($_SESSION['lib_user']['username'], ENT_QUOTES, 'UTF-8') ?></strong>
                </span>
              </li>
              <li class="nav-item">
                <a class="btn btn-outline-dark btn-sm" href="/signout">Sign Out</a>
              </li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link py-2" href="/signin">Sign In</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>