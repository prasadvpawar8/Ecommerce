<?= $this->include('admin/layout/header') ?>

<h1 class="mb-4">Manage Customers</h1>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?= $customer['id'] ?></td>
                        <td><?= $customer['name'] ?></td>
                        <td><?= $customer['email'] ?></td>
                        <td><?= $customer['phone'] ?></td>
                        <td>
                            <span class="badge bg-<?= $customer['status'] === 'active' ? 'success' : 'danger' ?>">
                                <?= ucfirst($customer['status']) ?>
                            </span>
                        </td>
                        <td><?= date('M d, Y', strtotime($customer['created_at'])) ?></td>
                        <td>
                            <a href="<?= base_url('admin/customers/' . $customer['id']) ?>" class="btn btn-sm btn-primary">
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
