<?= $this->include('admin/layout/header') ?>

<h1 class="mb-4">Order Details</h1>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Order Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Order Number:</strong> <?= $order['order_number'] ?></p>
                <p><strong>Order Date:</strong> <?= date('M d, Y H:i', strtotime($order['created_at'])) ?></p>
                <p><strong>Customer Email:</strong> <?= $order['billing_email'] ?></p>
                <p><strong>Customer Phone:</strong> <?= $order['billing_phone'] ?></p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Order Items</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td><?= $item['product_name'] ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td>$<?= number_format($item['product_price'], 2) ?></td>
                                <td>$<?= number_format($item['subtotal'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Billing Address</h5>
            </div>
            <div class="card-body">
                <p><?= $order['billing_address'] ?></p>
                <p><?= $order['billing_city'] ?>, <?= $order['billing_state'] ?> <?= $order['billing_zip'] ?></p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Shipping Address</h5>
            </div>
            <div class="card-body">
                <p><?= $order['shipping_address'] ?></p>
                <p><?= $order['shipping_city'] ?>, <?= $order['shipping_state'] ?> <?= $order['shipping_zip'] ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Order Summary</h5>
            </div>
            <div class="card-body">
                <p class="d-flex justify-content-between">
                    <span>Subtotal:</span>
                    <span>$<?= number_format($order['total_amount'], 2) ?></span>
                </p>
                <p class="d-flex justify-content-between">
                    <span>Shipping:</span>
                    <span>$<?= number_format($order['shipping_amount'], 2) ?></span>
                </p>
                <p class="d-flex justify-content-between">
                    <span>Tax:</span>
                    <span>$<?= number_format($order['tax_amount'], 2) ?></span>
                </p>
                <hr>
                <h5 class="d-flex justify-content-between">
                    <span>Total:</span>
                    <span>$<?= number_format($order['total_amount'] + $order['shipping_amount'] + $order['tax_amount'], 2) ?></span>
                </h5>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Update Order</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('admin/orders/' . $order['id'] . '/update') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="status" class="form-label">Order Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                            <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                            <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="payment_status" class="form-label">Payment Status</label>
                        <select class="form-select" id="payment_status" name="payment_status">
                            <option value="pending" <?= $order['payment_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="completed" <?= $order['payment_status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="failed" <?= $order['payment_status'] === 'failed' ? 'selected' : '' ?>>Failed</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Order</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
