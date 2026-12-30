<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Shopping Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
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
            <!-- Matching Deep Navy Header -->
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

                <form id="signupForm" action="<?= site_url('form-submit') ?>" method="post" autocomplete="off">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="inputName" class="form-label small fw-semibold text-dark">Full Name</label>
                        <input type="text"
                               name="user_name"
                               value="<?= esc(old('user_name')) ?>"
                               class="form-control"
                               id="inputName"
                               placeholder="JohnDoe"
                               autocomplete="off"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="inputEmail" class="form-label small fw-semibold text-dark">Email Address</label>
                        <input type="email"
                               name="user_email"
                               value="<?= esc(old('user_email')) ?>"
                               class="form-control no-autofill"
                               id="inputEmail"
                               placeholder="name@example.com"
                               autocomplete="off"
                               readonly
                               onfocus="this.removeAttribute('readonly');"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="inputPhone" class="form-label small fw-semibold text-dark">Phone Number</label>
                        <input type="tel"
                               name="user_phone"
                               value="<?= esc(old('user_phone')) ?>"
                               class="form-control"
                               id="inputPhone"
                               maxlength="10"
                               placeholder="10-digit mobile number"
                               autocomplete="off"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="inputPassword" class="form-label small fw-semibold text-dark">Password</label>
                        <input type="password"
                               name="user_password"
                               class="form-control no-autofill"
                               id="inputPassword"
                               placeholder="Minimum 6 characters"
                               autocomplete="new-password"
                               readonly
                               onfocus="this.removeAttribute('readonly');"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="confirmPassword" class="form-label small fw-semibold text-dark">Confirm Password</label>
                        <input type="password"
                               name="confirm_password"
                               class="form-control no-autofill"
                               id="confirmPassword"
                               placeholder="Re-enter password"
                               autocomplete="new-password"
                               readonly
                               onfocus="this.removeAttribute('readonly');"
                               required>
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
        window.addEventListener('pageshow', function () {
            document.querySelectorAll('.no-autofill').forEach(function (input) {
                if (!input.value || input.type === 'password') {
                    input.value = '';
                }
            });
        });
    </script>

</body>
</html>
