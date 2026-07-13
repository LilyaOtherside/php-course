<div class="col-12 col-sm-6 col-lg-4 col-xl-3 products-grid-item">
    <div class="card h-100">
        <img src="<?= \App\Services\FileService::url($product->thumbnail) ?>"
             alt="<?= $product->name ?>"
             class="card-img-top"
        />
        <div class="card-body d-flex flex-column gap-2">
            <p class="card-title fs-5"><?= $product->name ?></p>
            <p class="card-text mb-0"><?= $product->description ?></p>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between">
            <p class="price-tag mb-0"><?= price($product->getPrice()) ?></p>
            <form action="<?= route('cart/add') ?>" method="post" class="mb-0">
                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                <button type="submit" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-cart-plus"></i>
                    <span>Add to cart</span>
                </button>
            </form>
        </div>
    </div>
</div>