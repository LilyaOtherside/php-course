<?php if (!empty($cart)) : ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
            <tr>
                <th style="width: 10%"></th>
                <th>Product</th>
                <th style="width: 15%">Quantity</th>
                <th>Single Price</th>
                <th>Subtotal</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cart as $item) : ?>
                <tr>
                    <td>
                        <img class="img-fluid rounded"
                             src="<?= \App\Services\FileService::url($item['product']['thumbnail']) ?>"
                             alt="<?= $item['product']['name'] ?>"
                        />
                    </td>
                    <td class="fw-semibold"><?= $item['product']['name'] ?></td>
                    <td>
                        <form class="cart-quantity" action="<?= route('cart/update') ?>" method="post"
                              data-cart-qty data-product-id="<?= $item['product']['id'] ?>">
                            <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>"/>
                            <input type="number"
                                   name="quantity"
                                   class="form-control"
                                   value="<?= $item['quantity'] ?>"
                                   step="1"
                                   min="1"
                                   aria-label="Update quantity for <?= $item['product']['name'] ?>"
                            />
                        </form>
                    </td>
                    <td><?= price($item['product']['price']) ?></td>
                    <td><?= price(round($item['product']['price'] * $item['quantity'], 2)) ?></td>
                    <td>
                        <form class="d-inline-flex" method="post"
                              data-cart-remove data-product-id="<?= $item['product']['id'] ?>">
                            <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>"/>
                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                    title="Remove <?= $item['product']['name'] ?>">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="empty-state">
        <i class="fa-regular fa-face-smile-beam"></i>
        <p class="mb-3">Your cart is empty.</p>
        <a href="<?= route() ?>" class="btn btn-primary">Browse products</a>
    </div>
<?php endif; ?>
