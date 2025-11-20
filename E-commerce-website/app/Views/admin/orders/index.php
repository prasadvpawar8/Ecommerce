<?= $this->include('admin/layout/header') ?>

<h1 class="mb-4">Manage Orders</h1>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Payment Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order['order_number'] ?></td>
                        <td><?= $order['user_name'] ?></td>
                        <td>$<?= number_format($order['total_amount'], 2) ?></td>
                        <td>
                            <span class="badge bg-<?= $order['status'] === 'delivered' ? 'success' : 'warning' ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $order['payment_status'] === 'completed' ? 'success' : 'danger' ?>">
                                <?= ucfirst($order['payment_status']) ?>
                            </span>
                        </td>
                        <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                        <td>
                            <a href="<?= base_url('admin/orders/' . $order['id']) ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
