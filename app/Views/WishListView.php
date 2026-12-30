<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - Shopping Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cloudflare.com">
    <style>
        body {
            background-color: #f4f6f9;
        }

        /* Matching Deep Navy Gradient Navbar */
        .custom-navbar {
            background: linear-gradient(135deg, #0f2942 0%, #1d4e89 100%);
            padding: 0.85rem 0;
        }

        /* Pill Buttons & White Hover State */
        .nav-pill-btn {
            border-radius: 50px;
            padding: 0.45rem 1.1rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-pill-btn:hover {
            transform: translateY(-1px);
        }

        .nav-logout-btn {
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.45);
        }

        .nav-logout-btn:hover {
            background-color: rgba(255, 255, 255, 0.18);
            color: #ffffff !important;
            border-color: #ffffff;
        }

        /* Wishlist Cards */
        .wishlist-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .wishlist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.75rem 1.5rem rgba(15, 41, 66, 0.12) !important;
        }

        .card-img-wrapper {
            background-color: #ffffff;
            padding: 16px;
            border-bottom: 1px solid #eef1f5;
        }

        .card-img-top {
            height: 210px;
            object-fit: contain;
        }

        .empty-state {
            background: #ffffff;
            border-radius: 14px;
            padding: 3.5rem 1.5rem;
        }
    </style>
</head>

<body>
    <!-- Matching Header -->
    <!-- <div class="bg-white py-3 text-center border-bottom">
        <h2 class="mb-0 fw-bold text-dark">WELCOME TO E-COMMERCE DASHBOARD PORTAL</h2>
    </div> -->

    <!-- Matching Deep Navy Navbar -->
    <nav class="navbar navbar-dark custom-navbar shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 mb-0 d-flex align-items-center gap-2" href="<?= site_url('home') ?>">
                <i class="fa fa-shopping-bag"></i>
                <span>Shopping Website</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-light text-dark nav-pill-btn btn-sm fw-semibold" href="<?= site_url('home') ?>">
                    <i class="fa fa-arrow-left me-1"></i> Continue Shopping
                </a>

                <?php if (session()->get('islogged_in')): ?>
                    <a class="btn nav-pill-btn nav-logout-btn btn-sm" href="<?= site_url('logout') ?>">
                        <i class="fa fa-sign-out me-1"></i> Log Out
                    </a>
                <?php else: ?>
                    <a class="btn btn-light text-dark nav-pill-btn btn-sm fw-semibold" href="<?= site_url('signin') ?>">
                        <i class="fa fa-user me-1"></i> Sign In
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <!-- Flash Message -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center shadow-sm" role="alert">
                <span><i class="fa fa-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" onclick="this.parentElement.remove()" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Page Title & Item Counter Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center bg-white p-3 rounded-3 shadow-sm mb-4">
            <div class="d-flex align-items-center gap-2">
                <i class="fa fa-heart text-danger fs-4"></i>
                <h4 class="mb-0 fw-bold" style="color: #0f2942;">My Wishlist</h4>
            </div>
            <span class="badge rounded-pill fs-6 px-3 py-2" style="background-color: #1d4e89;">
                <?= count($wishlistItems ?? []) ?> <?= count($wishlistItems ?? []) === 1 ? 'Item' : 'Items' ?> Saved
            </span>
        </div>

        <!-- Wishlist Grid -->
        <?php if (!empty($wishlistItems)): ?>
            <div class="row g-4">
                <?php foreach ($wishlistItems as $item): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm wishlist-card">
                            <div class="card-img-wrapper">
                                <img src="<?= esc($item['product_imgurl']) ?>" class="card-img-top" alt="<?= esc($item['product_name']) ?>">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-capitalize fw-bold text-dark">
                                    <?= esc($item['product_name']) ?>
                                </h5>
                                <p class="card-text text-muted small">
                                    <?= esc($item['product_description']) ?>
                                </p>

                                <div class="mt-auto pt-3 border-top">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-muted small">Price</span>
                                        <span class="fw-bold fs-5 text-success mb-0">₹<?= esc($item['product_price']) ?></span>
                                    </div>

                                    <form action="<?= site_url('wishlist/remove/' . $item['product_id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger w-100 fw-semibold">
                                            <i class="fa fa-trash-o me-1"></i> Remove from Wishlist
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Empty State Card -->
            <div class="empty-state text-center shadow-sm">
                <i class="fa fa-heart-o text-muted mb-3" style="font-size: 3.5rem;"></i>
                <h4 class="fw-bold" style="color: #0f2942;">Your wishlist is empty</h4>
                <p class="text-muted mb-4">Save items you love while browsing so you can easily find them later.</p>
                <a href="<?= site_url('home') ?>" class="btn text-white px-4 py-2 fw-semibold" style="background-color: #1d4e89;">
                    <i class="fa fa-shopping-bag me-2"></i> Browse Products
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://jsdelivr.net" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
