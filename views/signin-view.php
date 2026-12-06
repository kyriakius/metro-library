<main class="form-signin w-100 m-auto px-3" style="max-width: 400px;">
    <form method="POST" action="/signin">
        <h1 class="h3 mb-3 fw-normal text-center">Sign in</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="floatingInput" name="identifier"
                placeholder="Username or email" required>
            <label for="floatingInput">Username or email address</label>
        </div>
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="floatingPassword" name="password"
                placeholder="Password" required>
            <label for="floatingPassword">Password</label>
        </div>
        <button class="btn btn-primary w-100" type="submit">Sign in</button>

        <p class="mt-3 mb-0 text-center text-body-secondary">
            Don't have an account? <a href="/register" class="text-decoration-none">Register</a>
        </p>
    </form>
</main>