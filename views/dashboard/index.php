<?php \Core\View::render('parts/header', ['headTitle' => 'Home page']); ?>
<div class="container">
    <div class="row">
        <?php \Core\View::render('dashboard/parts/categories', ['categories' => $categories, 'currentCategory' => $currentCategory, 'perPage' => $perPage]); ?>

        <div class="col-12 <?= (!empty($categories) ? 'col-lg-9 col-xl-10' : '') ?> d-flex flex-column gap-5">
            <?php \Core\View::render('dashboard/parts/products-grid', ['products' => $products['rows'], 'meta' => $products['meta'], 'perPage' => $perPage, 'title' => 'Products']) ?>
            <?php \Core\View::render('dashboard/parts/products-grid', ['products' => $additionalProducts, 'title' => 'Additional Products']) ?>
        </div>
    </div>
</div>
<?php \Core\View::render('parts/footer'); ?>