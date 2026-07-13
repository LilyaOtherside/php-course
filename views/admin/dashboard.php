<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Dashboard']); ?>

    <section class="admin-section py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-lg-4">
                    <div class="card h-100 text-center p-4">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-mug-saucer fa-2x text-primary"></i>
                            <h5 class="mb-0">Quick actions</h5>
                            <p class="text-muted mb-0">Jump straight to managing products and orders.</p>
                            <div class="d-flex flex-wrap gap-2 justify-content-center mt-2">
                                <a href="<?= route('admin/products') ?>" class="btn btn-outline-secondary btn-sm">Products</a>
                                <a href="<?= route('admin/orders') ?>" class="btn btn-outline-secondary btn-sm">Orders</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="card h-100 p-4">
                        <div class="card-body d-flex flex-column justify-content-center gap-3">
                            <h4 class="mb-0">Welcome to Coffee-CRM Admin</h4>
                            <p class="text-muted mb-0">Use the navigation above to review performance, adjust inventory and keep your team aligned. Key insights and analytics will appear here soon.</p>
                            <a href="<?= route() ?>" class="btn btn-link align-self-start p-0">View customer-facing storefront</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php \Core\View::render('admin/parts/footer');
