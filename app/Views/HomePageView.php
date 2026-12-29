<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Dashboard</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .home { text-align: center; padding: 15px 0; }
        .card-img-top { height: 250px; object-fit: contain; padding: 10px; }
    </style>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <link rel="stylesheet" href="https://jsdelivr.net">

</head>
<body>
    <!-- Add this inside your <head> tag -->

<!-- Header -->
<div class="bg-light py-3 text-center">
    <h2 class="mb-0 fw-bold">WELCOME TO E-COMMERCE DASHBOARD PORTAL</h2>
</div>

<!-- Navbar -->
<!-- Navbar -->
<nav class="navbar navbar-light" style="background-color: #4198d5;">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="<?= base_url('/') ?>">Shopp</a>
        <div class="d-flex align-items-center">
            <a class="btn btn-outline-light" href="<?= site_url('wishlist') ?>" style="background-color: #052842;">
                <i class="fa fa-heart-o"></i> WishList
                <?php if (!empty(session()->get('wishlist'))): ?>
                    <span class="badge bg-danger ms-1"><?= count(session()->get('wishlist')) ?></span>
                <?php endif; ?>
            </a>

            <?php if (session()->get('islogged_in')): ?>
                <a class="btn btn-outline-light btn-sm ms-2" href="<?= site_url('logout') ?>">Log Out</a>
            <?php else: ?>
                <a class="btn btn-light btn-sm ms-2" href="<?= site_url('signin') ?>">Sign In</a>
            <?php endif; ?>
        </div>
    </div>
</nav>


<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <!-- <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 20px; font-weight: bold; cursor: pointer; color: inherit;">
            &times;
        </button> -->
<?php endif; ?>


    <div class="container my-4">
        <?php if (!empty($products)): ?>
            <div class="row g-4">
                <?php foreach ($products as $row): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?= esc($row['product_imgurl']) ?>" class="card-img-top" alt="<?= esc($row['product_name']) ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-capitalize"><?= esc($row['product_name']) ?></h5>
                                <p class="card-text text-muted"><?= esc($row['product_description']) ?></p>
                                <p class="fw-bold fs-5 mt-auto">₹<?= esc($row['product_price']) ?></p>
                                
                                <form action="<?= site_url('wishlist-add') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= esc($row['product_id']) ?>">
                                    <button type="submit" class="btn btn-primary w-100">Add to Wishlist</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center">No products found in the database.</div>
        <?php endif; ?>
    </div>
    

</body>
</html>
