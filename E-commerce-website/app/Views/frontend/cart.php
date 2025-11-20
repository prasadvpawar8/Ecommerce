<?= $this->include('frontend/layout/header') ?>

<main class="container my-5">
    <h1>Shopping Cart</h1>

    <?php if (!empty($cart_items)): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td><?= $item['name'] ?></td>
                            <td>$<?= number_format($item['discount_price'] ?? $item['price'], 2) ?></td>
                            <td>
                                <input type="number" class="form-control" value="<?= $item['quantity'] ?>" min="1" onchange="updateCart(<?= $item['product_id'] ?>, this.value)">
                            </td>
                            <td>$<?= number_format(($item['discount_price'] ?? $item['price']) * $item['quantity'], 2) ?></td>
                            <td>
                                <button class="btn btn-danger btn-sm" onclick="removeFromCart(<?= $item['product_id'] ?>)">Remove</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row">
            <div class="col-md-8"></div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Order Summary</h5>
                        <p class="d-flex justify-content-between">
                            <span>Subtotal:</span>
                            <span>$<?= number_format($total, 2) ?></span>
                        </p>
                        <p class="d-flex justify-content-between">
                            <span>Shipping:</span>
                            <span>$0.00</span>
                        </p>
                        <hr>
                        <h5 class="d-flex justify-content-between">
                            <span>Total:</span>
                            <span>$<?= number_format($total, 2) ?></span>
                        </h5>
                        <a href="<?= base_url('checkout') ?>" class="btn btn-primary w-100 mt-3">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Your cart is empty. <a href="<?= base_url('products') ?>">Continue shopping</a>
        </div>
    <?php endif; ?>
</main>

<script>
function updateCart(productId, quantity) {
    $.ajax({
        url: '<?= base_url('cart/update') ?>',
        type: 'POST',
        data: { product_id: productId, quantity: quantity },
        success: function(response) {
            location.reload();
        }
    });
}

function removeFromCart(productId) {
    $.ajax({
        url: '<?= base_url('cart/remove') ?>',
        type: 'POST',
        data: { product_id: productId },
        success: function(response) {
            location.reload();
        }
    });
}
</script>

<?= $this->include('frontend/layout/footer') ?>
