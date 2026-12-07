const form = document.getElementById('signupForm');

if (form) {
    const email = document.getElementById('email');
    const emailFeedback = document.getElementById('emailFeedback');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');

    // At least 8 characters, 1 letter, and 1 number
    const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/;

    /**
     * Validates the email input field and toggles Bootstrap validation classes.
     *
     * @returns {boolean} True if the email is non-empty and matches valid email syntax.
     */
    function validateEmail() {
        if (email.validity.valueMissing) {
            emailFeedback.textContent = "Email is required.";
            email.classList.add('is-invalid');
            email.classList.remove('is-valid');
            return false;
        } else if (email.validity.typeMismatch) {
            emailFeedback.textContent = "Please enter a valid email address.";
            email.classList.add('is-invalid');
            email.classList.remove('is-valid');
            return false;
        } else {
            emailFeedback.textContent = "";
            email.classList.remove('is-invalid');
            email.classList.add('is-valid');
            return true;
        }
    }

    /**
     * Checks that the password contains at least 8 characters, one letter, and one digit.
     *
     * @returns {boolean} True if the password satisfies the complexity pattern.
     */
    function validatePassword() {
        const isValid = passwordRegex.test(password.value);

        if (!isValid) {
            password.setCustomValidity("Weak password");
            password.classList.add('is-invalid');
            password.classList.remove('is-valid');
        } else {
            password.setCustomValidity("");
            password.classList.remove('is-invalid');
            password.classList.add('is-valid');
        }

        return isValid;
    }

    /**
     * Verifies that the confirmation password matches the primary password and meets complexity rules.
     *
     * @param {boolean} [isSubmitting=false] Whether validation was triggered during form submission.
     * @returns {boolean} True if the confirmation field matches a valid primary password.
     */
    function validateConfirmPassword(isSubmitting = false) {
        const isPasswordValid = validatePassword();

        if (confirmPassword.value === "") {
            confirmPassword.setCustomValidity("Please confirm your password");
            if (isSubmitting) {
                confirmPassword.classList.add('is-invalid');
            } else {
                confirmPassword.classList.remove('is-invalid', 'is-valid');
            }
            return false;
        } else if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity("Passwords do not match");
            confirmPassword.classList.add('is-invalid');
            confirmPassword.classList.remove('is-valid');
            return false;
        } else if (isPasswordValid) {
            confirmPassword.setCustomValidity("");
            confirmPassword.classList.remove('is-invalid');
            confirmPassword.classList.add('is-valid');
            return true;
        } else {
            confirmPassword.setCustomValidity("Primary password does not meet requirements");
            confirmPassword.classList.remove('is-invalid', 'is-valid');
            return false;
        }
    }

    email.addEventListener('input', validateEmail);

    password.addEventListener('input', () => {
        validatePassword();
        validateConfirmPassword(false);
    });

    confirmPassword.addEventListener('input', () => validateConfirmPassword(false));

    form.addEventListener('submit', (event) => {
        const isEmailValid = validateEmail();
        const isPasswordValid = validatePassword();
        const isConfirmValid = validateConfirmPassword(true);

        if (!isEmailValid || !isPasswordValid || !isConfirmValid || !form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }

        form.classList.add('was-validated');
    });
}