<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Shopping Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cloudflare.com">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .auth-card {
            max-width: 430px;
            width: 100%;
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .auth-header {
            background: linear-gradient(135deg, #0f2942 0%, #1d4e89 100%);
            color: #ffffff;
            padding: 1.75rem 1.5rem;
            text-align: center;
        }

        .form-control {
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
        }

        .form-control:focus {
            border-color: #1d4e89;
            box-shadow: 0 0 0 0.2rem rgba(29, 78, 137, 0.2);
        }

        .btn-signin {
            background: linear-gradient(135deg, #0f2942 0%, #1d4e89 100%);
            border: none;
            border-radius: 8px;
            padding: 0.65rem;
            font-weight: 600;
            color: #ffffff;
            transition: opacity 0.2s ease, transform 0.15s ease;
        }

        .btn-signin:hover {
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
                <i class="fa fa-shopping-bag fs-2 mb-2"></i>
                <h4 class="fw-bold mb-1">Welcome Back</h4>
                <p class="small mb-0 opacity-75">Sign in to access your dashboard &amp; wishlist</p>
            </div>

            <div class="card-body p-4">
                <!-- Validation Errors -->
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

                <!-- Single Error Message (e.g., Invalid email or password) -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger py-2 small" role="alert">
                        <i class="fa fa-exclamation-circle me-1"></i>
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <!-- Success Status (e.g., After Registration) -->
                <?php if (session()->getFlashdata('status')): ?>
                    <div class="alert alert-success py-2 small" role="alert">
                        <i class="fa fa-check-circle me-1"></i>
                        <?= esc(session()->getFlashdata('status')) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('signin') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="user_email" class="form-label fw-semibold small text-dark">Email Address</label>
                        <input type="email"
                               name="user_email"
                               id="user_email"
                               class="form-control"
                               value="<?= esc(old('user_email')) ?>"
                               placeholder="name@example.com"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="user_password" class="form-label fw-semibold small text-dark">Password</label>
                        <input type="password"
                               name="user_password"
                               id="user_password"
                               class="form-control"
                               placeholder="Enter your password"
                               required>
                        <div id="passwordHelpBlock" class="form-text mt-1 small">
                            Must be at least 6 characters long.
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-signin">
                            <i class="fa fa-sign-in me-1"></i> Sign In
                        </button>
                    </div>

                    <div class="text-center mt-3 small">
                        <span class="text-muted">Don't have an account?</span>
                        <a href="<?= site_url('signup') ?>" class="fw-semibold text-decoration-none" style="color: #1d4e89;">
                            Sign Up here
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <a href="<?= site_url('home') ?>" class="text-muted small text-decoration-none mt-3">
            <i class="fa fa-arrow-left me-1"></i> Back to Shopping Website
        </a>
    </div>

</body>
</html>
