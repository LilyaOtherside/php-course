<ul class="list-group list-group-flush">
    <li class="list-group-item d-flex justify-content-between align-items-center">
        <span>Subtotal</span>
        <span class="fw-semibold"><?= price($subTotal) ?></span>
    </li>
    <li class="list-group-item d-flex justify-content-between align-items-center">
        <span>Discount</span>
        <span class="fw-semibold"><?= price($discount) ?></span>
    </li>
    <li class="list-group-item d-flex justify-content-between align-items-center">
        <span>Total</span>
        <span class="fw-semibold"><?= price($total) ?></span>
    </li>
</ul>
<form action="<?= route('orders/store') ?>" method="post" class="mt-3" data-place-order>
    <button type="submit" class="btn btn-success btn-lg w-100">
        Place order
    </button>
</form>
