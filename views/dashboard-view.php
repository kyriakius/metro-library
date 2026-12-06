<main class="flex-grow-1">
    <section class="container my-4 my-lg-5">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Shared Profile & Avatar Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="row align-items-center g-4">
                    <div class="col-auto">
                        <?php if (!empty($avatar)): ?>
                            <img src="<?= htmlspecialchars($avatar, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                                width="80" height="80"
                                class="rounded-circle border flex-shrink-0"
                                style="width: 80px; height: 80px; aspect-ratio: 1 / 1; object-fit: cover;">
                        <?php else: ?>
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-semibold flex-shrink-0"
                                style="width: 80px; height: 80px; background-color: #9e1b32; font-size: 1.75rem;"
                                aria-hidden="true">
                                <?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 col-md">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h1 class="h3 mb-0"><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></h1>
                            <span class="badge <?= $isLibrarian ? 'bg-dark' : 'bg-secondary' ?>">
                                <?= $isLibrarian ? 'Librarian' : 'Member' ?>
                            </span>
                        </div>
                        <?php if ($email !== ''): ?>
                            <p class="text-secondary small mb-0"><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 col-lg-5">
                        <form action="/upload-avatar" method="POST" enctype="multipart/form-data">
                            <label for="avatarInput" class="form-label small fw-medium mb-1">
                                Update Profile Picture <span class="text-secondary">(JPG, PNG, WebP &middot; max 2 MB)</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <input type="file" class="form-control" id="avatarInput" name="avatar"
                                    accept="image/jpeg,image/png,image/webp" required>
                                <button type="submit" class="btn btn-primary">Upload</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($isLibrarian): ?>
            <!-- Librarian Actions -->
            <h2 class="h4 mb-3">Librarian Controls</h2>
            <div class="row g-3 g-lg-4">
                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 card-title">Manage Books</h3>
                            <p class="card-text text-secondary flex-grow-1">
                                Add new books to the catalog, configure details and copy counts, or delete records.
                            </p>
                            <a href="/manage-books" class="btn btn-primary btn-responsive">Manage Catalog</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 card-title">Member Reservations</h3>
                            <p class="card-text text-secondary flex-grow-1">
                                View all active and pending book reservations placed by library members.
                            </p>
                            <a href="/manage-reservations" class="btn btn-outline-dark btn-responsive">View Reservations</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 card-title">Enter Loan from Reservation</h3>
                            <p class="card-text text-secondary flex-grow-1">
                                Convert a member's active reservation into a checked-out loan when they pick up the book.
                            </p>
                            <a href="/manage-reservations?action=issue" class="btn btn-outline-dark btn-responsive">Issue Loan</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 card-title">Enter Returns</h3>
                            <p class="card-text text-secondary flex-grow-1">
                                Log returned books from active loans and restore available copies to the catalog.
                            </p>
                            <a href="/manage-loans" class="btn btn-outline-dark btn-responsive">Record Return</a>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Member Actions -->
            <h2 class="h4 mb-3">Member Services</h2>
            <div class="row g-3 g-lg-4">
                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 card-title">Browse Catalog &amp; Reserve</h3>
                            <p class="card-text text-secondary flex-grow-1">
                                Search available books by title, author, or category and place new reservations online.
                            </p>
                            <a href="/books" class="btn btn-primary btn-responsive">Browse Catalog</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 card-title">My Reservations</h3>
                            <p class="card-text text-secondary flex-grow-1">
                                View your current book reservations, check pickup readiness, or cancel pending holds.
                            </p>
                            <a href="/my-reservations" class="btn btn-outline-dark btn-responsive">View &amp; Cancel Reservations</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 card-title">Active Loans &amp; Return Dates</h3>
                            <p class="card-text text-secondary flex-grow-1">
                                View the books currently checked out to your account along with their scheduled return dates.
                            </p>
                            <a href="/my-loans" class="btn btn-outline-dark btn-responsive">View Active Loans</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <h3 class="h5 card-title">Borrowing History</h3>
                            <p class="card-text text-secondary flex-grow-1">
                                Review your past loans, completed returns, and previous reading activity.
                            </p>
                            <a href="/history" class="btn btn-outline-dark btn-responsive">View History</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </section>
</main>