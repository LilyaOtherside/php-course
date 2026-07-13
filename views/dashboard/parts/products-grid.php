<section class="products-grid">
    <div class="d-flex flex-wrap align-item-center justify-content-between gap-2 products-grid-title">
        <h3 class="mb-0"><?= $title ?></h3>
    </div>
    <?php if (!empty($meta)): ?>
        <form id="perPage" action="<?= route('') ?>" method="get"
              class="d-flex flex-wrap align-item-center justify-content-end gap-2 products-grid-title">
            <select name="perPage" class="form-control w-25" onchange="document.getElementById('perPage').submit()">
                <option value="5" <?= ($perPage === 5 ? 'selected' : '') ?>>5</option>
                <option value="10" <?= ($perPage === 10 ? 'selected' : '') ?>>10</option>
                <option value="15" <?= ($perPage === 15 ? 'selected' : '') ?>>15</option>
                <option value="20" <?= ($perPage === 20 ? 'selected' : '') ?>>20</option>
            </select>
        </form>
    <?php endif; ?>
</section>
<div class="row g-4 pt-3">
    <?php if (!empty($products)) : ?>
        <?php foreach ($products as $product) {
            \Core\View::render('dashboard/parts/products-item', [
                    'product' => $product,
            ]);
        } ?>
        <?php
        if (!empty($meta)) {
            \Core\View::paginate('/', $meta);
        }
        ?>
    <?php else: ?>
        <div class="col-12 empty-state">
            <i class="fa-regular fa-face-sad-tear"></i>
            <p class="mb-0">
                There are no products to show just yet. Try to adjust your filters
            </p>
        </div>
    <?php endif; ?>
</div>
