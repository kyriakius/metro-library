<?php
$hasFilters = ($search !== '' || $category !== '' || $availableOnly);
?>
<main class="flex-grow-1">
    <section class="container my-4 my-lg-5">

        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h2 mb-1">Library Catalog</h1>
                <p class="text-secondary mb-0">Search and browse our collection.</p>
            </div>
            <?php if ($isLibrarian): ?>
                <a href="/manage-books" class="btn btn-primary btn-sm">Manage Catalog</a>
            <?php endif; ?>
        </div>

        <!-- Search & Filter Bar -->
        <form method="GET" action="/books" class="card shadow-sm p-3 p-md-4 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="searchInput" class="form-label small fw-medium">Search</label>
                    <input type="text" class="form-control" id="searchInput" name="q"
                        placeholder="Title, author, or ISBN..."
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <label for="categorySelect" class="form-label small fw-medium">Category</label>
                    <select class="form-select" id="categorySelect" name="category">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $category === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-2">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="availableCheck" name="available" value="1"
                            <?= $availableOnly ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="availableCheck">
                            Available only
                        </label>
                    </div>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <?php if ($hasFilters): ?>
                        <a href="/books" class="btn btn-outline-secondary">Reset</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- Result Count -->
        <p class="small text-secondary mb-3">
            Showing <strong><?= count($books) ?></strong> <?= count($books) === 1 ? 'book' : 'books' ?>
        </p>

        <!-- Catalog Grid -->
        <?php if (empty($books)): ?>
            <div class="card shadow-sm p-5 text-center">
                <h2 class="h4 mb-2">No books found</h2>
                <p class="text-secondary mb-3">Try adjusting your search keywords or clearing active filters.</p>
                <?php if ($hasFilters): ?>
                    <div>
                        <a href="/books" class="btn btn-primary btn-sm">Clear Filters</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($books as $book): ?>
                    <?php
                    $status      = strtolower(trim($book['book_status'] ?? ''));
                    $isAvailable = ($status === 'available');
                    ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm overflow-hidden">
                            <?php if (!empty($book['cover_image'])): ?>
                                <div class="ratio ratio-16x9">
                                    <img src="<?= htmlspecialchars($book['cover_image'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="card-img-top object-fit-cover"
                                        alt="<?= htmlspecialchars($book['book_title'], ENT_QUOTES, 'UTF-8') ?>"
                                        loading="lazy">
                                </div>
                            <?php else: ?>
                                <div class="ratio ratio-16x9 bg-light border-bottom">
                                    <div class="d-flex flex-column align-items-center justify-content-center text-center p-3">
                                        <span class="small text-uppercase text-secondary fw-semibold">
                                            <?= htmlspecialchars($book['category'] ?: 'Metro Collection', ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <span class="small text-secondary">
                                        <?= htmlspecialchars($book['category'] ?? 'General', ENT_QUOTES, 'UTF-8') ?>
                                    </span>

                                    <?php if ($isAvailable): ?>
                                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">
                                            Available
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border">
                                            <?= htmlspecialchars(ucfirst($status ?: 'Unavailable'), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <h2 class="h5 card-title mb-1">
                                    <?= htmlspecialchars($book['book_title'], ENT_QUOTES, 'UTF-8') ?>
                                </h2>
                                <p class="text-secondary small mb-2">
                                    by <?= htmlspecialchars($book['book_author'], ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <?php if (!empty($book['isbn'])): ?>
                                    <p class="small text-body-secondary mb-3">
                                        ISBN: <?= htmlspecialchars($book['isbn'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                <?php endif; ?>

                                <div class="mt-auto pt-3 border-top">
                                    <?php if ($isLibrarian): ?>
                                        <a href="/manage-books?edit=<?= (int) $book['book_id'] ?>"
                                            class="btn btn-outline-dark btn-sm w-100">
                                            Configure Book
                                        </a>
                                    <?php elseif ($user): ?>
                                        <?php if ($isAvailable): ?>
                                            <form method="POST" action="/reserve">
                                                <input type="hidden" name="book_id" value="<?= (int) $book['book_id'] ?>">
                                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                                    Reserve Book
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled>
                                                Currently <?= htmlspecialchars(ucfirst($status ?: 'Unavailable'), ENT_QUOTES, 'UTF-8') ?>
                                            </button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="/signin" class="btn btn-outline-dark btn-sm w-100">
                                            Sign in to Reserve
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </section>
</main>