<?php \Core\View::render('parts/header', ['headTitle' => 'Home page']); ?>
<div class="container">
    <div class="row">
        <?php foreach($products as $product): ?>
            <div class="col-12 col-md-4 col-lg-3">
                <h3><?= $product->name ?></h3>
                <p class="text-success">Category: <?= $product->category?->name ?? '' ?></p>
                <p>Prce: <?= $product->price ?></p>
                <ul>
                    <?php foreach($product->recipes as $recipe): ?>
                    <li><?= $recipe->ingredient?->name ?> - <?= $recipe->amount ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php \Core\View::render('parts/footer'); ?>