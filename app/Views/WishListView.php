<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist</title>
    <!-- <link href="https://jsdelivr.net" rel="stylesheet"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .card-img-top {
            height: 220px;
            object-fit: contain;
            padding: 10px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('/') ?>">← Back</a>
            <span class="navbar-text text-white">My Wishlist</span>
        </div>
    </nav>

    <div>
         <?php $wishlistSession = session()->get('wishlist') ?? []; ?>
        <h3>Products added:
            <span> <?= count($wishlistSession) ?></span>
        </h3>
    </div>

    <div class="container my-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" onclick="this.parentElement.remove()" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($wishlistItems)): ?>
            <div class="row g-4">
                <?php foreach ($wishlistItems as $item): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?= esc($item['product_imgurl']) ?>" class="card-img-top" alt="<?= esc($item['product_name']) ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-capitalize"><?= esc($item['product_name']) ?></h5>
                                <p class="card-text text-muted"><?= esc($item['product_description']) ?></p>
                                <p class="fw-bold fs-5 mt-auto">₹<?= esc($item['product_price']) ?></p>

                                <form action="<?= base_url('wishlist/remove/' . $item['product_id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger w-100">Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                Your wishlist is empty. <a href="<?= base_url('/') ?>">Browse products</a>.
            </div>
        <?php endif; ?>
    </div>
    <script src="https://jsdelivr.net" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>

</html>