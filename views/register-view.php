<main class="form-signin w-auto m-auto">
    <form>
        <h1 class="h3 mb-3 fw-normal text-center">Create an account</h1>
        
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="floatingName" placeholder="John Doe" required>
            <label for="floatingName">Full name</label>
        </div>

        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="floatingEmail" placeholder="name@example.com" required>
            <label for="floatingEmail">Email address</label>
        </div>

        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="floatingPassword" placeholder="Password" required>
            <label for="floatingPassword">Password</label>
        </div>

        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="floatingConfirmPassword" placeholder="Confirm Password" required>
            <label for="floatingConfirmPassword">Confirm password</label>
        </div>

        <button class="btn btn-primary btn-responsive d-block mx-auto" type="submit">Sign up</button>
        
        <p class="mt-3 mb-0 text-center text-body-secondary">
            Already have an account? <a href="/signin" class="text-decoration-none">Sign in</a>
        </p>
    </form>
</main>