<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            background-color: #f4f6f9;
        }
        /* Modern Deep Navy Gradient Navbar */
        .custom-navbar {
            background: linear-gradient(135deg, #0f2942 0%, #1d4e89 100%);
            padding: 0.85rem 0;
        }
        /* Navbar Pill Buttons (WishList & Cart) */
        .nav-pill-btn {
            background-color: rgba(255, 255, 255, 0.14);
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 50px;
            padding: 0.45rem 1.1rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .nav-pill-btn:hover,
        .nav-pill-btn:focus {
            background-color: rgba(255, 255, 255, 0.26);
            color: #ffffff !important;
            border-color: #ffffff;
            transform: translateY(-1px);
        }
        .nav-auth-btn {
            border-radius: 50px;
            padding: 0.45rem 1.1rem;
            font-weight: 500;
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
        /* Product Card Styling */
        .product-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.75rem 1.5rem rgba(15, 41, 66, 0.12) !important;
        }
        .card-img-wrapper {
            background-color: #ffffff;
            padding: 16px;
            border-bottom: 1px solid #eef1f5;
        }
        .card-img-top {
            height: 230px;
            object-fit: contain;
        }
        /* Circular Heart Icon Toggle Button */
        .wishlist-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid #e9ecef;
            background-color: #f8f9fa;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.15s ease, background-color 0.15s ease;
        }
        .wishlist-btn:hover {
            transform: scale(1.1);
            background-color: #fff0f3;
            border-color: #ffccd5;
        }
        /* Matching Navy Add to Cart Pill Button */
        .add-cart-btn {
            background: linear-gradient(135deg, #0f2942 0%, #1d4e89 100%);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 0.45rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s ease, transform 0.15s ease;
        }
        .add-cart-btn:hover {
            color: #ffffff;
            opacity: 0.92;
            transform: translateY(-1px);
        }
        /* Matching Navy Plus/Minus Quantity Pill */
        .qty-pill {
            background: linear-gradient(135deg, #0f2942 0%, #1d4e89 100%);
            border-radius: 50px;
            padding: 0.22rem 0.4rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 6px rgba(15, 41, 66, 0.18);
        }
        .qty-pill .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: none;
            background-color: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .qty-pill .qty-btn:hover {
            background-color: rgba(255, 255, 255, 0.35);
        }
        .qty-pill .qty-value {
            color: #ffffff;
            font-weight: 600;
            font-size: 0.9rem;
            min-width: 18px;
            text-align: center;
            user-select: none;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark custom-navbar shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 mb-0 d-flex align-items-center gap-2" href="<?= site_url('home') ?>">
                <i class="fa fa-shopping-bag"></i>
                <span>Shopping Website</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <?php $wishlistSession = session()->get('wishlist') ?? []; ?>
                <a class="btn nav-pill-btn" href="<?= site_url('wishlist') ?>">
                    <i class="fa fa-heart text-danger me-1"></i> WishList
                    <span id="wishlist-count" class="badge rounded-pill bg-danger ms-1 <?= empty($wishlistSession) ? 'd-none' : '' ?>">
                        <?= count($wishlistSession) ?>
                    </span>
                </a>

                <!-- Cart Link in Navbar -->
                <?php
                    $cartItems = $cartItems ?? [];
                    $cartCount = array_sum($cartItems);
                ?>
                <a class="btn nav-pill-btn" href="<?= site_url('cart') ?>">
                    <i class="fa fa-shopping-cart me-1"></i> Cart
                    <span id="cart-count" class="badge rounded-pill bg-warning text-dark ms-1 <?= $cartCount <= 0 ? 'd-none' : '' ?>">
                        <?= esc($cartCount) ?>
                    </span>
                </a>

                <?php if (session()->get('islogged_in')): ?>
                    <a class="btn nav-auth-btn nav-logout-btn btn-sm" href="<?= site_url('logout') ?>">
                        <i class="fa fa-sign-out me-1"></i> Log Out
                    </a>
                <?php else: ?>
                    <a class="btn btn-light text-dark nav-auth-btn btn-sm fw-semibold" href="<?= site_url('signin') ?>">
                        <i class="fa fa-user me-1"></i> Sign In
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div id="ajax-flash-container" class="container mt-3">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center shadow-sm" role="alert">
                <span><i class="fa fa-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?></span>
                <button type="button" class="btn-close" onclick="this.parentElement.remove()" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex justify-content-between align-items-center shadow-sm" role="alert">
                <span><i class="fa fa-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')) ?></span>
                <button type="button" class="btn-close" onclick="this.parentElement.remove()" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <input type="hidden" id="csrf_token" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0" style="color: #0f2942;">Featured Products</h4>
            <span class="text-muted small"><?= count($products ?? []) ?> products available</span>
        </div>

        <?php if (!empty($products)): ?>
            <div class="row g-4">
                <?php foreach ($products as $row): ?>
                    <?php
                        $isWishlisted = in_array($row['product_id'], $wishlistSession);
                        $qty = (int) ($cartItems[$row['product_id']] ?? 0);
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm product-card">
                            <div class="card-img-wrapper">
                                <img src="<?= esc($row['product_imgurl']) ?>" class="card-img-top" alt="<?= esc($row['product_name']) ?>">
                            </div>

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-capitalize fw-bold text-dark"><?= esc($row['product_name']) ?></h5>
                                <p class="card-text text-muted small"><?= esc($row['product_description']) ?></p>

                                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                    <div>
                                        <span class="text-muted small d-block" style="line-height: 1;">Price</span>
                                        <span class="fw-bold fs-5 text-success">₹<?= esc($row['product_price']) ?></span>
                                    </div>

                                    <!-- Action Group: Wishlist Heart + Add to Cart / Plus-Minus -->
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button"
                                                class="wishlist-btn"
                                                data-product-id="<?= esc($row['product_id']) ?>"
                                                title="<?= $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' ?>">
                                            <i class="fa <?= $isWishlisted ? 'fa-heart text-danger' : 'fa-heart-o text-secondary' ?>"></i>
                                        </button>

                                        <div class="cart-action-wrapper" data-product-id="<?= esc($row['product_id']) ?>">
                                            <!-- Shown when quantity is 0 -->
                                            <button type="button" class="btn add-cart-btn <?= $qty > 0 ? 'd-none' : '' ?>" data-action="add">
                                                <i class="fa fa-cart-plus"></i> Add to Cart
                                            </button>

                                            <!-- Shown when quantity >= 1 -->
                                            <div class="qty-pill <?= $qty > 0 ? '' : 'd-none' ?>">
                                                <button type="button" class="qty-btn" data-action="decrease" aria-label="Decrease quantity">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                                <span class="qty-value"><?= $qty ?></span>
                                                <button type="button" class="qty-btn" data-action="increase" aria-label="Increase quantity">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center shadow-sm">No products found in the database.</div>
        <?php endif; ?>
    </div>

    <script>
        function showFlashMessage(message, type = 'success') {
            const container = document.getElementById('ajax-flash-container');
            container.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show d-flex justify-content-between align-items-center shadow-sm" role="alert">
                    <span>${message}</span>
                    <button type="button" class="btn-close" onclick="this.parentElement.remove()" aria-label="Close"></button>
                </div>
            `;
        }

        // 1. Wishlist Toggle AJAX
        document.querySelectorAll('.wishlist-btn').forEach(button => {
            button.addEventListener('click', function () {
                const productId = this.getAttribute('data-product-id');
                const icon      = this.querySelector('i');
                const csrfInput = document.getElementById('csrf_token');

                const formData = new FormData();
                formData.append('product_id', productId);
                formData.append(csrfInput.name, csrfInput.value);

                fetch('<?= site_url('wishlist/toggle') ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.csrf) csrfInput.value = data.csrf;

                    if (data.status === 'added') {
                        icon.classList.remove('fa-heart-o', 'text-secondary');
                        icon.classList.add('fa-heart', 'text-danger');
                        this.title = 'Remove from Wishlist';
                        showFlashMessage(data.message || 'Item added to wishlist!', 'success');
                    } else if (data.status === 'removed') {
                        icon.classList.remove('fa-heart', 'text-danger');
                        icon.classList.add('fa-heart-o', 'text-secondary');
                        this.title = 'Add to Wishlist';
                        showFlashMessage(data.message || 'Item removed from wishlist!', 'warning');
                    }

                    const badge = document.getElementById('wishlist-count');
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.classList.remove('d-none');
                    } else {
                        badge.textContent = '0';
                        badge.classList.add('d-none');
                    }
                })
                .catch(error => console.error('Wishlist toggle error:', error));
            });
        });

        // 2. Add to Cart & Plus / Minus AJAX
        document.querySelectorAll('.cart-action-wrapper').forEach(wrapper => {
            const productId = wrapper.getAttribute('data-product-id');
            const addBtn    = wrapper.querySelector('.add-cart-btn');
            const qtyPill   = wrapper.querySelector('.qty-pill');
            const qtyValue  = wrapper.querySelector('.qty-value');

            function updateCartQuantity(action) {
                const csrfInput = document.getElementById('csrf_token');
                const formData  = new FormData();
                formData.append('product_id', productId);
                formData.append('action', action); // 'add', 'increase', or 'decrease'
                formData.append(csrfInput.name, csrfInput.value);

                fetch('<?= site_url('cart/update-qty') ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.csrf) csrfInput.value = data.csrf;

                    if (data.status === 'unauthenticated') {
                        window.location.href = data.redirect || '<?= site_url('signin') ?>';
                        return;
                    }

                    if (data.status === 'success') {
                        const newQty = parseInt(data.item_qty, 10) || 0;
                        qtyValue.textContent = newQty;

                        if (newQty > 0) {
                            addBtn.classList.add('d-none');
                            qtyPill.classList.remove('d-none');
                        } else {
                            qtyPill.classList.add('d-none');
                            addBtn.classList.remove('d-none');
                        }

                        // Update Navbar Cart Badge
                        const cartBadge = document.getElementById('cart-count');
                        if (data.cart_count > 0) {
                            cartBadge.textContent = data.cart_count;
                            cartBadge.classList.remove('d-none');
                        } else {
                            cartBadge.textContent = '0';
                            cartBadge.classList.add('d-none');
                        }
                    } else if (data.message) {
                        showFlashMessage(data.message, 'danger');
                    }
                })
                .catch(error => console.error('Cart update error:', error));
            }

            wrapper.querySelectorAll('button[data-action]').forEach(btn => {
                btn.addEventListener('click', function () {
                    updateCartQuantity(this.getAttribute('data-action'));
                });
            });
        });
    </script>
    <script src="https://jsdelivr.net" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
