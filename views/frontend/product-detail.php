<?php
// views/frontend/product-detail.php

require_once BASE_PATH . '/views/frontend/layouts/header.php';
?>

<main class="pdp">

    <!-- BREADCRUMB -->
    <section class="pdp-breadcrumb">
        <div class="container">
            <a href="#">Home</a> /
            <a href="#">Category</a> /
            <span>Product Name</span>
        </div>
    </section>

    <!-- MAIN PDP SECTION -->
    <section class="pdp-main">
        <div class="container pdp-grid">

            <!-- LEFT: PRODUCT GALLERY -->
            <div class="pdp-gallery">
                <div class="pdp-main-image">
                    <img src="<?= BASE_URL ?>/public/assets/images/product-placeholder.png" alt="Product Image">
                </div>

                <div class="pdp-thumbnails">
                    <img src="<?= BASE_URL ?>/public/assets/images/product-placeholder.png" alt="">
                    <img src="<?= BASE_URL ?>/public/assets/images/product2.png" alt="">
                    <img src="<?= BASE_URL ?>/public/assets/images/product3.png" alt="">
                </div>
            </div>

            <!-- RIGHT: PRODUCT INFO -->
            <div class="pdp-info">

                <h1 class="pdp-title">Sample Product Name</h1>

                <div class="pdp-rating">
                    ⭐⭐⭐⭐☆ <span>(23 reviews)</span>
                </div>

                <div class="pdp-price">
                    ₹ 49,999
                </div>

                <div class="pdp-stock">
                    In Stock
                </div>

                <!-- VARIANTS -->
                <div class="pdp-variants">
                    <p>Color:</p>
                    <div class="variant-options">
                        <button class="variant active">Black</button>
                        <button class="variant">Blue</button>
                        <button class="variant">Silver</button>
                    </div>
                </div>

                <!-- QUANTITY -->
                <div class="pdp-quantity">
                    <label>Quantity</label>
                    <input type="number" value="1" min="1">
                </div>

                <!-- CTA BUTTONS -->
                <div class="pdp-actions">
                    <button class="btn-primary">Add to Cart</button>
                    <button class="btn-secondary">Buy Now</button>
                </div>

                <!-- TRUST INFO -->
                <div class="pdp-trust">
                    <p>✔ Cash on Delivery available</p>
                    <p>✔ 7 Days easy return</p>
                    <p>✔ Fast delivery</p>
                </div>

            </div>
        </div>
    </section>

    <!-- DESCRIPTION / TABS (STATIC FOR NOW) -->
  <!-- PDP TABS -->
<section class="pdp-tabs">
    <div class="container">

        <!-- Tabs buttons -->
        <div class="tab-buttons">
            <button class="tab-btn active" data-tab="description">
                Description
            </button>
            <button class="tab-btn" data-tab="reviews">
                Reviews (23)
            </button>
        </div>

        <!-- Tab contents -->
        <div class="tab-content">

            <div class="tab-panel active" id="description">
                <p>
                    This is a sample product description.  
                    Actual description database se aayega.
                </p>
            </div>

            <div class="tab-panel" id="reviews">
                <p>No reviews yet.</p>
            </div>

        </div>
    </div>
</section>



</main>

<!-- STICKY MOBILE ADD TO CART -->
<div class="mobile-sticky-cta">
    <div class="cta-content">
        <span class="price">₹ 49,999</span>
        <button class="btn-primary">Add to Cart</button>
    </div>
</div>

<?php
require_once BASE_PATH . '/views/frontend/layouts/footer.php';
?>
