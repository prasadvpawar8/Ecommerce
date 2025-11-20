<?= $this->include('frontend/layout/header') ?>

<main class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Filter by Category</h5>
                </div>
                <div class="card-body">
                    <a href="<?= base_url('products') ?>" class="d-block mb-2">All Products</a>
                    <?php foreach ($categories as $category): ?>
                        <a href="<?= base_url('products?category=' . $category['id']) ?>" class="d-block mb-2">
                            <?= $category['name'] ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Products -->
        <div class="col-md-9">
            <div class="mb-4">
                <h2>Products</h2>
                <p class="text-muted">Showing <?= count($products) ?> of <?= $total_products ?> products</p>
            </div>

            <div class="row">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-card h-100">
                            <img src="<?= base_url($product['image']) ?>" class="card-img-top" alt="<?= $product['name'] ?>" style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= $product['name'] ?></h5>
                                <p class="card-text text-muted"><?= substr($product['description'], 0, 50) ?>...</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <?php if ($product['discount_price']): ?>
                                            <span class="h5 text-danger">$<?= number_format($product['discount_price'], 2) ?></span>
                                            <span class="text-muted text-decoration-line-through">$<?= number_format($product['price'], 2) ?></span>
                                        <?php else: ?>
                                            <span class="h5">$<?= number_format($product['price'], 2) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <a href="<?= base_url('product/' . $product['id']) ?>" class="btn btn-primary btn-sm w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $i === $current_page ? 'active' : '' ?>">
                                <a class="page-link" href="<?= base_url('products?page=' . $i) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</main>

<?= $this->include('frontend/layout/footer') ?>
