<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4 p-sm-5">
                        <h3 class="card-title text-center fw-bold mb-1">Create an Account</h3>
                        <p class="text-muted text-center small mb-4">Fill in your details to get started</p>

                        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                        <?php if (! empty($errors)): ?>
                            <div class="alert alert-danger py-2 small" role="alert">
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?= site_url('form-submit') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="inputName" class="form-label small fw-semibold">Full Name</label>
                                <input type="text" name="user_name" value="<?= old('user_name') ?>" class="form-control" id="inputName" placeholder="John Doe" required>
                            </div>

                            <div class="mb-3">
                                <label for="inputEmail" class="form-label small fw-semibold">Email Address</label>
                                <input type="email" name="user_email" value="<?= old('user_email') ?>" class="form-control" id="inputEmail" placeholder="name@example.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="inputPhone" class="form-label small fw-semibold">Phone Number</label>
                                <input type="tel" name="user_phone" value="<?= old('user_phone') ?>" class="form-control" id="inputPhone" placeholder="Enter phone number" required>
                            </div>

                            <div class="mb-3">
                                <label for="inputPassword" class="form-label small fw-semibold">Password</label>
                                <input type="password" name="user_password" class="form-control" id="inputPassword" placeholder="Create a password" required>
                            </div>

                            <div class="mb-4">
                                <label for="confirmPassword" class="form-label small fw-semibold">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" id="confirmPassword" placeholder="Re-enter password" required>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary fw-semibold py-2">Sign Up</button>
                            </div>

                            <p class="text-center text-muted small mb-0">
                                Already have an account? <a href="<?= base_url('/') ?>" class="text-decoration-none fw-semibold">Sign In</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
