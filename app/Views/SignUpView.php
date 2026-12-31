<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Shopping Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Fixed Font Awesome CDN link so your icons render properly -->
    <link rel="stylesheet" href="https://cloudflare.com">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .auth-card {
            max-width: 460px;
            width: 100%;
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }
        .auth-header {
            background: linear-gradient(135deg, #0f2942 0%, #1d4e89 100%);
            color: #ffffff;
            padding: 1.65rem 1.5rem;
            text-align: center;
        }
        .form-control {
            border-radius: 8px;
            padding: 0.6rem 0.9rem;
            background-color: #ffffff !important;
        }
        .form-control:focus {
            border-color: #1d4e89;
            box-shadow: 0 0 0 0.2rem rgba(29, 78, 137, 0.2);
        }
        /* Keep red border & shadow when invalid */
        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        .btn-signup {
            background: linear-gradient(135deg, #0f2942 0%, #1d4e89 100%);
            border: none;
            border-radius: 8px;
            padding: 0.65rem;
            font-weight: 600;
            color: #ffffff;
            transition: opacity 0.2s ease, transform 0.15s ease;
        }
        .btn-signup:hover {
            color: #ffffff;
            opacity: 0.94;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="container d-flex flex-column justify-content-center align-items-center min-vh-100 py-4">
    <div class="card shadow auth-card">
        <div class="auth-header">
            <i class="fa fa-user-plus fs-2 mb-2"></i>
            <h4 class="fw-bold mb-1">Create an Account</h4>
            <p class="small mb-0 opacity-75">Join Shopping Website to save &amp; sync your wishlist</p>
        </div>

        <div class="card-body p-4">
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger py-2 small" role="alert">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Added 'novalidate' to disable default browser popup tooltips -->
            <form id="signupForm" action="<?= site_url('form-submit') ?>" method="post" autocomplete="off" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="inputName" class="form-label small fw-semibold text-dark">Full Name</label>
                    <input type="text" name="user_name" value="<?= esc(old('user_name')) ?>" class="form-control" id="inputName" placeholder="John Doe" autocomplete="off">
                    <div class="invalid-feedback" id="nameError"></div>
                </div>

                <div class="mb-3">
                    <label for="inputEmail" class="form-label small fw-semibold text-dark">Email Address</label>
                    <input type="email" name="user_email" value="<?= esc(old('user_email')) ?>" class="form-control no-autofill" id="inputEmail" placeholder="name@example.com" autocomplete="off" readonly onfocus="this.removeAttribute('readonly');">
                    <div class="invalid-feedback" id="emailError"></div>
                </div>

                <div class="mb-3">
                    <label for="inputPhone" class="form-label small fw-semibold text-dark">Phone Number</label>
                    <input type="tel" name="user_phone" value="<?= esc(old('user_phone')) ?>" class="form-control" id="inputPhone" maxlength="10" placeholder="10-digit mobile number" autocomplete="off">
                    <div class="invalid-feedback" id="phoneError"></div>
                </div>

                <div class="mb-3">
                    <label for="inputPassword" class="form-label small fw-semibold text-dark">Password</label>
                    <input type="password" name="user_password" class="form-control no-autofill" id="inputPassword" placeholder="Minimum 6 characters" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');">
                    <div class="invalid-feedback" id="passwordError"></div>
                </div>

                <div class="mb-4">
                    <label for="confirmPassword" class="form-label small fw-semibold text-dark">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control no-autofill" id="confirmPassword" placeholder="Re-enter password" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');">
                    <div class="invalid-feedback" id="confirmPasswordError"></div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-signup">
                        <i class="fa fa-check-circle me-1"></i> Sign Up
                    </button>
                </div>

                <p class="text-center text-muted small mb-0">
                    Already have an account?
                    <a href="<?= site_url('signin') ?>" class="text-decoration-none fw-semibold" style="color: #1d4e89;">
                        Sign In
                    </a>
                </p>
            </form>
        </div>
    </div>

    <a href="<?= site_url('home') ?>" class="text-muted small text-decoration-none mt-3">
        <i class="fa fa-arrow-left me-1"></i> Back to Shopping Website
    </a>
</div>

<script>
    // Clear autofilled values on page show
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('.no-autofill').forEach(function (input) {
            if (!input.value || input.type === 'password') {
                input.value = '';
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('signupForm');
        const inputName = document.getElementById('inputName');
        const inputEmail = document.getElementById('inputEmail');
        const inputPhone = document.getElementById('inputPhone');
        const inputPassword = document.getElementById('inputPassword');
        const confirmPassword = document.getElementById('confirmPassword');

        // Helper to show error below input
        function setError(input, errorId, message) {
            input.classList.add('is-invalid');
            document.getElementById(errorId).textContent = message;
        }

        // Helper to clear error
        function clearError(input, errorId) {
            input.classList.remove('is-invalid');
            document.getElementById(errorId).textContent = '';
        }

        // Validation rules
        function validateForm() {
            let isValid = true;

            // 1. Full Name
            const nameVal = inputName.value.trim();
            if (nameVal === '') {
                setError(inputName, 'nameError', 'Please enter your full name.');
                isValid = false;
            } else if (nameVal.length < 3) {
                setError(inputName, 'nameError', 'Full name must be at least 3 characters.');
                isValid = false;
            } else {
                clearError(inputName, 'nameError');
            }

            // 2. Email Address
            const emailVal = inputEmail.value.trim();
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailVal === '') {
                setError(inputEmail, 'emailError', 'Please enter your email address.');
                isValid = false;
            } else if (!emailPattern.test(emailVal)) {
                setError(inputEmail, 'emailError', 'Please enter a valid email address.');
                isValid = false;
            } else {
                clearError(inputEmail, 'emailError');
            }

            // 3. Phone Number (10 digits)
            const phoneVal = inputPhone.value.trim();
            const phonePattern = /^[0-9]{10}$/;
            if (phoneVal === '') {
                setError(inputPhone, 'phoneError', 'Please enter your phone number.');
                isValid = false;
            } else if (!phonePattern.test(phoneVal)) {
                setError(inputPhone, 'phoneError', 'Please enter a valid 10-digit mobile number.');
                isValid = false;
            } else {
                clearError(inputPhone, 'phoneError');
            }

            // 4. Password
            const passVal = inputPassword.value;
            if (passVal === '') {
                setError(inputPassword, 'passwordError', 'Please enter a password.');
                isValid = false;
            } else if (passVal.length < 6) {
                setError(inputPassword, 'passwordError', 'Password must be at least 6 characters.');
                isValid = false;
            } else {
                clearError(inputPassword, 'passwordError');
            }

            // 5. Confirm Password
            const confirmVal = confirmPassword.value;
            if (confirmVal === '') {
                setError(confirmPassword, 'confirmPasswordError', 'Please confirm your password.');
                isValid = false;
            } else if (confirmVal !== passVal) {
                setError(confirmPassword, 'confirmPasswordError', 'Passwords do not match.');
                isValid = false;
            } else {
                clearError(confirmPassword, 'confirmPasswordError');
            }

            return isValid;
        }

        // Trigger validation on form submit
        form.addEventListener('submit', function (e) {
            if (!validateForm()) {
                e.preventDefault(); // Stop form submission if invalid
            }
        });

        // Clear error automatically as the user types
        const fieldMap = [
            { input: inputName, errorId: 'nameError' },
            { input: inputEmail, errorId: 'emailError' },
            { input: inputPhone, errorId: 'phoneError' },
            { input: inputPassword, errorId: 'passwordError' },
            { input: confirmPassword, errorId: 'confirmPasswordError' }
        ];

        fieldMap.forEach(item => {
            item.input.addEventListener('input', function () {
                if (item.input.classList.contains('is-invalid')) {
                    clearError(item.input, item.errorId);
                }
            });
        });

        // Allow only digits in phone input
        inputPhone.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });
</script>

</body>
</html>
