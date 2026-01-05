<?php
require_once BASE_PATH . '/views/frontend/layouts/header.php';
?>

<!-- HERO SECTION -->
<section class="py-5">
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
            <h1 class="fw-bold mb-3">
                Shop Smart. <br> Buy Better.
            </h1>
            <p class="text-muted mb-4">
                Discover quality products at the best prices.
                Simple, fast and secure shopping experience.
            </p>
            <a href="#" class="btn btn-primary btn-lg">
                Shop Now
            </a>
        </div>

        <div class="col-md-6 text-center">
            <img src="<?= BASE_URL ?>/public/assets/images/hero-placeholder.png"
                 class="img-fluid"
                 alt="Ecommerce shopping">
        </div>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="py-5">
    <h2 class="mb-4">Featured Products</h2>

    <div class="row g-4">
        <?php for ($i = 1; $i <= 4; $i++): ?>
            <div class="col-6 col-md-3">
                <div class="card h-100">
                    <img src="<?= BASE_URL ?>/public/assets/images/product-placeholder.png"
                         class="card-img-top"
                         alt="Product">

                    <div class="card-body">
                        <h6 class="card-title mb-1">Sample Product <?= $i ?></h6>
                        <p class="text-muted mb-2">₹999</p>
                        <button class="btn btn-primary w-100">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="py-5 bg-light rounded">
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <h5>Fast Delivery</h5>
            <p class="text-muted">Quick and reliable shipping</p>
        </div>
        <div class="col-md-4 mb-3">
            <h5>Secure Payment</h5>
            <p class="text-muted">Safe & trusted checkout</p>
        </div>
        <div class="col-md-4 mb-3">
            <h5>Easy Returns</h5>
            <p class="text-muted">Hassle-free returns</p>
        </div>
    </div>
</section>

<?php
require_once BASE_PATH . '/views/frontend/layouts/footer.php';
