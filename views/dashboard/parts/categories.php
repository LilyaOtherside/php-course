<?php if (!empty($categories)): ?>
    <div class="col-12 col-lg-3 col-xl-2">
        <aside class="card h-100">
            <div class="card-header">
                <h3 class="h5 mb-0">Categories</h3>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="<?= routeWithParams('', ['category' => null, 'page' => 1]) ?>"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= is_null($currentCategory) ? 'active' : '' ?>"
                        <?= is_null($currentCategory) ? 'aria-current="page"' : '' ?>
                    >
                        <span>All items</span>
                        <i class="fa-solid <?= is_null($currentCategory) ? 'fa-mug-saucer' : 'fa-chevron-right' ?> text-muted"></i>
                    </a>
                    <?php foreach($categories as $category): ?>
                        <a href="<?= routeWithParams('', ['category' => $category->id, 'page' => 1]) ?>"
                           class="<?= $currentCategory == $category->id ? 'active' : '' ?> list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                            <?= $currentCategory == $category->id ? 'aria-current="page"' : '' ?>
                        >
                            <span><?= $category->name ?></span>
                            <i class="fa-solid <?= $currentCategory == $category->id ? 'fa-mug-saucer' : 'fa-chevron-right' ?> text-muted"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>
    </div>
<?php endif; ?>