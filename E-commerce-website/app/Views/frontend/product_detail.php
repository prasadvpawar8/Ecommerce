<?= $this->include('frontend/layout/header') ?>

<main class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?= base_url($product['image']) ?>" class="img-fluid" alt="<?= $product['name'] ?>">
        </div>
        <div class="col-md-6">
            <h1><?= $product['name'] ?></h1>
            <p class="text-muted"><?= $product['category_name'] ?></p>
            
            <div class="mb-3">
                <?php if ($product['discount_price']): ?>
                    <span class="h3 text-danger">$<?= number_format($product['discount_price'], 2) ?></span>
                    <span class="text-muted text-decoration-line-through ms-2">$<?= number_format($product['price'], 2) ?></span>
                <?php else: ?>
                    <span class="h3">$<?= number_format($product['price'], 2) ?></span>
                <?php endif; ?>
            </div>

            <p><?= $product['description'] ?></p>

            <div class="mb-3">
                <p><strong>Stock:</strong> <?= $product['stock'] > 0 ? '<span class="badge bg-success">In Stock</span>' : '<span class="badge bg-danger">Out of Stock</span>' ?></p>
                <p><strong>SKU:</strong> <?= $product['sku'] ?></p>
            </div>

            <?php if (session()->get('user_id')): ?>
                <div class="mb-3">
                    <input type="number" id="quantity" class="form-control" value="1" min="1" max="<?= $product['stock'] ?>" style="width: 100px;">
                </div>
                <button class="btn btn-primary btn-lg me-2" onclick="addToCart(<?= $product['id'] ?>)">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
                <button class="btn btn-outline-danger btn-lg" onclick="addToWishlist(<?= $product['id'] ?>)">
                    <i class="fas fa-heart"></i> Add to Wishlist
                </button>
            <?php else: ?>
                <a href="<?= base_url('auth/login') ?>" class="btn btn-primary btn-lg">Login to Shop</a>
            <?php endif; ?>

            <!-- Reviews Section -->
            <div class="mt-5">
                <h3>Customer Reviews</h3>
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h5 class="card-title">Rating: <?= str_repeat('⭐', $review['rating']) ?></h5>
                                </div>
                                <p class="card-text"><?= $review['comment'] ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No reviews yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <div class="row mt-5">
        <h3 class="mb-4">Related Products</h3>
        <?php foreach ($related_products as $related): ?>
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <img src="<?= base_url($related['image']) ?>" class="card-img-top" alt="<?= $related['name'] ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $related['name'] ?></h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <?php if ($related['discount_price']): ?>
                                    <span class="h5 text-danger">$<?= number_format($related['discount_price'], 2) ?></span>
                                <?php else: ?>
                                    <span class="h5">$<?= number_format($related['price'], 2) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="<?= base_url('product/' . $related['id']) ?>" class="btn btn-primary btn-sm w-100">View</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<script>
function addToCart(productId) {
    const quantity = document.getElementById('quantity').value;
    $.ajax({
        url: '<?= base_url('cart/add') ?>',
        type: 'POST',
        data: { product_id: productId, quantity: quantity },
        success: function(response) {
            alert(response.message);
        }
    });
}

function addToWishlist(productId) {
    $.ajax({
        url: '<?= base_url('wishlist/add') ?>',
        type: 'POST',
        data: { product_id: productId },
        success: function(response) {
            alert(response.message);
        }
    });
}
</script>

<?= $this->include('frontend/layout/footer') ?>
