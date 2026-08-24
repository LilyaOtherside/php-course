<?php
/**
 * Empty modal shells. Their bodies are filled over AJAX:
 * - #cart-modal    <- GET /cart              (cart-modal.js)
 * - #product-modal <- GET /products/{id}     (product-modal.js)
 */
?>
<div class="modal fade" id="cart-modal" tabindex="-1" aria-labelledby="cart-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cart-modal-title">
                    <i class="fa-solid fa-cart-shopping me-2"></i>Your cart
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div data-cart-items>
                    <div class="text-center py-5 text-muted">
                        <span class="spinner-border spinner-border-sm me-2"></span>Loading...
                    </div>
                </div>
            </div>
            <div class="modal-footer d-block" data-cart-summary></div>
        </div>
    </div>
</div>

<div class="modal fade" id="product-modal" tabindex="-1" aria-labelledby="product-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" data-product-body>
            <div class="modal-body text-center py-5 text-muted">
                <span class="spinner-border spinner-border-sm me-2"></span>Loading...
            </div>
        </div>
    </div>
</div>

<div class="toast-stack" data-toast-stack aria-live="polite" aria-atomic="true"></div>
