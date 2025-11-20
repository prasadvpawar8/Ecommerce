<?= $this->include('frontend/layout/header') ?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="alert alert-success text-center">
                <h2><i class="fas fa-check-circle"></i> Order Placed Successfully!</h2>
                <p>Thank you for your order. Your order number is: <strong><?= $order['order_number'] ?></strong></p>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Order Details</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order Number:</strong> <?= $order['order_number'] ?></p>
                    <p><strong>Order Date:</strong> <?= date('M d, Y', strtotime($order['created_at'])) ?></p>
                    <p><strong>Total Amount:</strong> $<?= number_format($order['total_amount'], 2) ?></p>
                    <p><strong>Status:</strong> <span class="badge bg-warning"><?= ucfirst($order['status']) ?></span></p>

                    <h6 class="mt-4">Items Ordered:</h6>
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

            <div class="mt-4">
                <a href="<?= base_url('account/orders') ?>" class="btn btn-primary">View My Orders</a>
                <a href="<?= base_url('products') ?>" class="btn btn-secondary">Continue Shopping</a>
            </div>
        </div>
    </div>
</main>

<?= $this->include('frontend/layout/footer') ?>
