<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .home { text-align: center; padding: 15px 0; }
        .card-img-top { height: 250px; object-fit: contain; padding: 10px; }
        .wishlist-btn {
            border: none;
            background: transparent;
            font-size: 1.5rem;
            cursor: pointer;
            transition: transform 0.15s ease;
        }
        .wishlist-btn:hover { transform: scale(1.15); }
    </style>
</head>
<body>

<!-- Header -->
<div class="bg-light py-3 text-center">
    <h2 class="mb-0 fw-bold">WELCOME TO E-COMMERCE DASHBOARD PORTAL</h2>
</div>

<!-- Navbar -->
<nav class="navbar navbar-light" style="background-color: #4198d5;">
    <div class="container">
        <h3 style="color : white;">Shopping Website</h3>
        <div class="d-flex align-items-center">
            <?php $wishlistSession = session()->get('wishlist') ?? []; ?>
            <a class="btn btn-outline-light" href="<?= site_url('wishlist') ?>" style="background-color: #052842;">
                <i class="fa fa-heart-o"></i> WishList
                <span id="wishlist-count" class="badge bg-danger ms-1 <?= empty($wishlistSession) ? 'd-none' : '' ?>">
                    <?= count($wishlistSession) ?>
                </span>
            </a>

            <?php if (session()->get('islogged_in')): ?>
                <a class="btn btn-outline-light btn-sm ms-2" href="<?= site_url('logout') ?>">Log Out</a>
            <?php else: ?>
                <a class="btn btn-light btn-sm ms-2" href="<?= site_url('signin') ?>">Sign In</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Dynamic AJAX Flash Message Container -->
<div id="ajax-flash-container" class="container mt-3">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center" role="alert">
            <span><?= esc(session()->getFlashdata('success')) ?></span>
            <button type="button" class="btn-close" onclick="this.parentElement.remove()" aria-label="Close"></button>
        </div>
    <?php endif; ?>
</div>

<!-- Hidden CSRF input for AJAX -->
<input type="hidden" id="csrf_token" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

<div class="container my-4">
    <?php if (!empty($products)): ?>
        <div class="row g-4">
            <?php foreach ($products as $row): ?>
                <?php $isWishlisted = in_array($row['product_id'], $wishlistSession); ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= esc($row['product_imgurl']) ?>" class="card-img-top" alt="<?= esc($row['product_name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-capitalize"><?= esc($row['product_name']) ?></h5>
                            <p class="card-text text-muted"><?= esc($row['product_description']) ?></p>

                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
                                <span class="fw-bold fs-5 mb-0">₹<?= esc($row['product_price']) ?></span>

                                <!-- Heart Logo Button Only -->
                                <button type="button"
                                        class="wishlist-btn"
                                        data-product-id="<?= esc($row['product_id']) ?>"
                                        title="<?= $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' ?>">
                                    <i class="fa <?= $isWishlisted ? 'fa-heart text-danger' : 'fa-heart-o text-secondary' ?>"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">No products found in the database.</div>
    <?php endif; ?>
</div>

<script>
// Helper to render Bootstrap flash message dynamically
function showFlashMessage(message, type = 'success') {
    const container = document.getElementById('ajax-flash-container');
    container.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show d-flex justify-content-between align-items-center" role="alert">
            <span>${message}</span>
            <button type="button" class="btn-close" onclick="this.parentElement.remove()" aria-label="Close"></button>
        </div>
    `;
}

document.querySelectorAll('.wishlist-btn').forEach(button => {
    button.addEventListener('click', function () {
        const productId = this.getAttribute('data-product-id');
        const icon = this.querySelector('i');
        const csrfInput = document.getElementById('csrf_token');

        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append(csrfInput.name, csrfInput.value);

        fetch('<?= site_url('wishlist/toggle') ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.csrf) {
                csrfInput.value = data.csrf;
            }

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
</script>


    <!-- <script src="https://jsdelivr.net" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> -->

</body>
</html>
