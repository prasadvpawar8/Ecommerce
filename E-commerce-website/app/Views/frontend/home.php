<?= $this->include('frontend/layout/header') ?>

<main>
    <!-- Banner Carousel -->
    <div id="bannerCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php foreach ($banners as $key => $banner): ?>
                <div class="carousel-item <?= $key === 0 ? 'active' : '' ?>">
                    <img src="<?= base_url($banner['image']) ?>" class="d-block w-100" alt="<?= $banner['title'] ?>" style="height: 400px; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block">
                        <h5><?= $banner['title'] ?></h5>
                        <a href="<?= base_url($banner['link']) ?>" class="btn btn-primary">Shop Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="container">
        <!-- Categories Section -->
        <section class="mb-5">
            <h2 class="mb-4">Shop by Category</h2>
            <div class="row">
                <?php foreach ($categories as $category): ?>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('products?category=' . $category['id']) ?>" class="text-decoration-none">
                            <div class="card category-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-box fa-3x mb-3 text-primary"></i>
                                    <h5 class="card-title"><?= $category['name'] ?></h5>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Featured Products Section -->
        <section class="mb-5">
            <h2 class="mb-4">Featured Products</h2>
            <div class="row">
                <?php foreach ($featured_products as $product): ?>
                    <div class="col-md-3 mb-4">
                        <div class="card product-card h-100">
                            <img src="<?= base_url($product['image']) ?>" class="card-img-top" alt="<?= $product['name'] ?>" style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= $product['name'] ?></h5>
                                <p class="card-text text-muted"><?= substr($product['description'], 0, 50) ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <?php if ($product['discount_price']): ?>
                                            <span class="h5 text-danger">$<?= number_format($product['discount_price'], 2) ?></span>
                                            <span class="text-muted text-decoration-line-through">$<?= number_format($product['price'], 2) ?></span>
                                        <?php else: ?>
                                            <span class="h5">$<?= number_format($product['price'], 2) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white">
                                <a href="<?= base_url('product/' . $product['id']) ?>" class="btn btn-primary btn-sm w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>

<?= $this->include('frontend/layout/footer') ?>
