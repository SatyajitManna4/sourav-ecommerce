<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Shopping Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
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

        /* Seamless password field with embedded eye button */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 2.75rem;
        }

        .toggle-password-btn {
            position: absolute;
            top: 50%;
            right: 0.65rem;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #6c757d;
            padding: 0.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .toggle-password-btn:hover {
            color: #1d4e89;
        }

        .toggle-password-btn:focus {
            outline: none;
            color: #1d4e89;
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

            <div class="auth-header">
                <svg xmlns="http://w3.org" width="32" height="32" fill="currentColor" class="mb-2" viewBox="0 0 16 16">
                    <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5z"/>
                </svg>
                <h4 class="fw-bold mb-1">Welcome Back</h4>
                <p class="small mb-0 opacity-75">Sign in to access your dashboard &amp; wishlist</p>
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

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger py-2 small" role="alert">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('status')): ?>
                    <div class="alert alert-success py-2 small" role="alert">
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
                        <div class="password-wrapper">
                            <input type="password"
                                   name="user_password"
                                   id="user_password"
                                   class="form-control"
                                   placeholder="Enter your password"
                                   required>
                            <button type="button"
                                    class="toggle-password-btn"
                                    id="togglePassword"
                                    aria-label="Show password"
                                    title="Show password">
                              
                                <svg id="eyeOpenIcon" xmlns="http://w3.org" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                    <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                                </svg>
                              
                                <svg id="eyeClosedIcon" class="d-none" xmlns="http://w3.org" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7.029 7.029 0 0 0 2.79-.588zM5.21 3.088A7.028 7.028 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474L5.21 3.089z"/>
                                    <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829l-2.83-2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12-.708.708z"/>
                                </svg>
                            </button>
                        </div>
                        <div id="passwordHelpBlock" class="form-text mt-1 small">
                            Must be at least 6 characters long.
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-signin">
                            Sign In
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
            &larr; Back to Shopping Website
        </a>
    </div>

    <script>
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('user_password');
        const eyeOpenIcon = document.getElementById('eyeOpenIcon');
        const eyeClosedIcon = document.getElementById('eyeClosedIcon');

        togglePasswordBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';

            eyeOpenIcon.classList.toggle('d-none', isHidden);
            eyeClosedIcon.classList.toggle('d-none', !isHidden);
            this.title = isHidden ? 'Hide password' : 'Show password';
            this.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    </script>

</body>
</html>
