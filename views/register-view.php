<main class="form-signin w-100 m-auto px-3 py-4" style="max-width: 400px;">
    <form class="needs-validation" novalidate id="signupForm" method="POST" action="/register">
        <h1 class="h3 mb-3 fw-normal text-center">Create an account</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="username" placeholder="Username" name="username"
                value="<?= htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <label for="username">Username</label>
            <div class="invalid-feedback">Required</div>
        </div>

        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="email" placeholder="name@example.com" name="email"
                value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <label for="email">Email address</label>
            <div class="invalid-feedback" id="emailFeedback">Required</div>
        </div>

        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
            <label for="password">Password</label>
            <div class="form-text" id="passwordHelp">Must be at least 8 characters and <br>include a letter and a
                number.</div>
        </div>

        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="confirmPassword" name="confirm_password"
                placeholder="Confirm Password" required>
            <label for="confirmPassword">Confirm password</label>
            <div class="invalid-feedback">Passwords do not match.</div>
        </div>

        <div class="form-floating mb-3">
            <select class="form-select" name="role" required id="role">
                <option value="member">Member</option>
                <option value="librarian">Librarian</option>
            </select>
            <label for="role">Choose a role:</label>
            <div class="invalid-feedback">Required</div>
        </div>

        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="code" name="code" required>
            <label for="code">Registration Code</label>
            <div class="invalid-feedback">Required</div>
        </div>

        <button class="btn btn-primary w-100" type="submit">Sign up</button>

        <p class="mt-3 mb-0 text-center text-body-secondary">
            Already have an account? <a href="/signin" class="text-decoration-none">Sign in</a>
        </p>
    </form>
</main>