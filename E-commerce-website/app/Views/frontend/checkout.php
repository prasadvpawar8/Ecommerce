<?= $this->include('frontend/layout/header') ?>

<main class="container my-5">
    <h1>Checkout</h1>

    <div class="row">
        <div class="col-md-8">
            <form method="POST" action="<?= base_url('checkout/process') ?>">
                <?= csrf_field() ?>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Billing Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="billing_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="billing_name" name="billing_name" value="<?= session()->get('name') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="billing_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="billing_email" name="billing_email" value="<?= session()->get('email') ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="billing_phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="billing_phone" name="billing_phone" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="billing_address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="billing_address" name="billing_address" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="billing_city" class="form-label">City</label>
                                <input type="text" class="form-control" id="billing_city" name="billing_city" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="billing_state" class="form-label">State</label>
                                <input type="text" class="form-control" id="billing_state" name="billing_state" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="billing_zip" class="form-label">ZIP Code</label>
                                <input type="text" class="form-control" id="billing_zip" name="billing_zip" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="shipping_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="shipping_name" name="shipping_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shipping_address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="shipping_address" name="shipping_address" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="shipping_city" class="form-label">City</label>
                                <input type="text" class="form-control" id="shipping_city" name="shipping_city" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="shipping_state" class="form-label">State</label>
                                <input type="text" class="form-control" id="shipping_state" name="shipping_state" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="shipping_zip" class="form-label">ZIP Code</label>
                                <input type="text" class="form-control" id="shipping_zip" name="shipping_zip" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                            <label class="form-check-label" for="cod">
                                Cash on Delivery
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="card" value="card">
                            <label class="form-check-label" for="card">
                                Credit/Debit Card
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">Place Order</button>
            </form>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Order Summary</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?= $item['name'] ?> x <?= $item['quantity'] ?></span>
                            <span>$<?= number_format(($item['discount_price'] ?? $item['price']) * $item['quantity'], 2) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span>$0.00</span>
                    </div>
                    <hr>
                    <h5 class="d-flex justify-content-between">
                        <span>Total:</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </h5>
                </div>
            </div>
        </div>
    </div>
</main>

<?= $this->include('frontend/layout/footer') ?>
