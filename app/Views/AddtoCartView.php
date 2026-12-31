<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .custom-navbar {
            background: linear-gradient(135deg, #0f2942 0%, #1d4e89 100%);
            padding: 0.85rem 0;
        }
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
        }
        .cart-card {
            border: none;
            border-radius: 14px;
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
                    <span class="badge rounded-pill bg-danger ms-1 <?= empty($wishlistSession) ? 'd-none' : '' ?>">
                        <?= count($wishlistSession) ?>
                    </span>
                </a>

                <?php $cartCount = array_sum(array_column($cartItems ?? [], 'quantity')); ?>
                <a class="btn nav-pill-btn active" href="<?= site_url('cart') ?>">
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

    <!-- Hidden CSRF Input for AJAX -->
    <input type="hidden" id="csrf_token" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

    <!-- Main Cart Container -->
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0" style="color: #0f2942;">Your Shopping Cart</h4>
            <a href="<?= site_url('home') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="fa fa-arrow-left me-1"></i> Continue Shopping
            </a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa fa-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div id="empty-cart-box" class="card cart-card shadow-sm p-5 text-center <?= empty($cartItems) ? '' : 'd-none' ?>">
            <i class="fa fa-shopping-cart fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Your cart is empty.</h5>
            <div class="mt-3">
                <a href="<?= site_url('home') ?>" class="btn btn-primary rounded-pill px-4">Browse Products</a>
            </div>
        </div>

        <?php if (!empty($cartItems)): ?>
            <div id="cart-table-card" class="card cart-card shadow-sm">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th style="width: 170px;">Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="cart-tbody">
                                <?php foreach ($cartItems as $item): ?>
                                    <tr class="cart-row"
                                        data-product-id="<?= esc($item['product_id']) ?>"
                                        data-price="<?= esc((float) $item['product_price']) ?>">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?= esc($item['product_imgurl']) ?>" width="55" height="55" style="object-fit: contain;" class="me-3 rounded border bg-white p-1" alt="<?= esc($item['product_name']) ?>">
                                                <span class="fw-semibold text-capitalize"><?= esc($item['product_name']) ?></span>
                                            </div>
                                        </td>
                                        <td>₹<?= number_format((float) $item['product_price'], 2) ?></td>
                                        <td>
                                            <div class="qty-pill">
                                                <button type="button" class="qty-btn" data-action="decrease" aria-label="Decrease quantity">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                                <span class="qty-value"><?= esc($item['quantity']) ?></span>
                                                <button type="button" class="qty-btn" data-action="increase" aria-label="Increase quantity">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-success row-subtotal">₹<?= number_format((float) $item['subtotal'], 2) ?></td>
                                        <td>
                                            <form action="<?= site_url('cart/remove/' . $item['cart_id']) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fa fa-trash"></i> Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end align-items-center border-top pt-3 mt-3">
                        <div class="text-end">
                            <h5 class="mb-2">Grand Total: <span id="grand-total" class="text-success fw-bold">₹<?= number_format((float) $grandTotal, 2) ?></span></h5>
                            <a href="<?= site_url('checkout') ?>" class="btn btn-success rounded-pill px-4">
                                Proceed to Checkout <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function formatINR(amount) {
            return '₹' + amount.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function recalculateGrandTotal() {
            let total = 0;
            document.querySelectorAll('.cart-row').forEach(row => {
                const price = parseFloat(row.getAttribute('data-price')) || 0;
                const qty   = parseInt(row.querySelector('.qty-value').textContent, 10) || 0;
                total += price * qty;
            });

            const grandTotalEl = document.getElementById('grand-total');
            if (grandTotalEl) {
                grandTotalEl.textContent = formatINR(total);
            }

            // Show empty cart card if last item was reduced to 0
            if (document.querySelectorAll('.cart-row').length === 0) {
                const tableCard = document.getElementById('cart-table-card');
                const emptyBox  = document.getElementById('empty-cart-box');
                if (tableCard) tableCard.classList.add('d-none');
                if (emptyBox) emptyBox.classList.remove('d-none');
            }
        }

        document.querySelectorAll('.cart-row').forEach(row => {
            const productId  = row.getAttribute('data-product-id');
            const unitPrice  = parseFloat(row.getAttribute('data-price')) || 0;
            const qtyValueEl = row.querySelector('.qty-value');
            const subtotalEl = row.querySelector('.row-subtotal');

            row.querySelectorAll('.qty-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const action    = this.getAttribute('data-action'); // 'increase' or 'decrease'
                    const csrfInput = document.getElementById('csrf_token');

                    const formData = new FormData();
                    formData.append('product_id', productId);
                    formData.append('action', action);
                    formData.append(csrfInput.name, csrfInput.value);

                    fetch('<?= site_url('cart/update-qty') ?>', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.csrf) {
                            csrfInput.value = data.csrf;
                            // Keep Remove form CSRF tokens in sync too
                            document.querySelectorAll(`input[name="${csrfInput.name}"]`).forEach(input => {
                                input.value = data.csrf;
                            });
                        }

                        if (data.status === 'unauthenticated') {
                            window.location.href = data.redirect || '<?= site_url('signin') ?>';
                            return;
                        }

                        if (data.status === 'success') {
                            const newQty = parseInt(data.item_qty, 10) || 0;

                            if (newQty <= 0) {
                                row.remove();
                            } else {
                                qtyValueEl.textContent = newQty;
                                subtotalEl.textContent = formatINR(unitPrice * newQty);
                            }

                            recalculateGrandTotal();

                            // Update Navbar Cart Badge
                            const cartBadge = document.getElementById('cart-count');
                            if (data.cart_count > 0) {
                                cartBadge.textContent = data.cart_count;
                                cartBadge.classList.remove('d-none');
                            } else {
                                cartBadge.textContent = '0';
                                cartBadge.classList.add('d-none');
                            }
                        }
                    })
                    .catch(error => console.error('Cart update error:', error));
                });
            });
        });
    </script>
    <script src="https://jsdelivr.net" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
