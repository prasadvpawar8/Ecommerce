<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Manage Banners</h1>
    <a href="<?= base_url('admin/banners/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Banner
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($banners as $banner): ?>
                    <tr>
                        <td><?= $banner['id'] ?></td>
                        <td><?= $banner['title'] ?></td>
                        <td><img src="<?= base_url($banner['image']) ?>" alt="<?= $banner['title'] ?>" style="height: 50px;"></td>
                        <td>
                            <span class="badge bg-<?= $banner['status'] === 'active' ? 'success' : 'danger' ?>">
                                <?= ucfirst($banner['status']) ?>
                            </span>
                        </td>
                        <td><?= $banner['sort_order'] ?></td>
                        <td>
                            <a href="<?= base_url('admin/banners/' . $banner['id'] . '/edit') ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= base_url('admin/banners/' . $banner['id'] . '/delete') ?>" class="btn btn-sm btn-danger delete-btn">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
