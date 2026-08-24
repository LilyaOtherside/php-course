(() => {
    const sel = {
        quickAdd: '[data-add-to-cart]',
        cartBtn: '[data-cart-open]',
        modal: '#cart-modal',
        count: '.cart-count',
        items: '[data-cart-items]',
        summary: '[data-cart-summary]',
        qty: '[data-cart-qty]',
        remove: '[data-cart-remove]',
        placeOrder: '[data-place-order]'
    }
    let instance = null

    const quickAdds = document.querySelectorAll(sel.quickAdd)

    const addToCart = async (button, body) => {
        button.setAttribute('disabled', 'disabled')

        try {
            const {message, cart} = await http('/cart/add', {method: 'POST', body})

            cartRefresh(cart)
            notify(message)

            return true
        } catch (error) {
            notify(error.message, 'danger')

            return false
        } finally {
            button.removeAttribute('disabled')
        }
    }

    const modal = () => {
        const element = document.querySelector(sel.modal)

        if (element) {
            instance = new bootstrap.Modal(element)
        }

        return instance
    }

    const cartRefresh = (payload) => {
        if (!payload) {
            return
        }

        document.querySelectorAll(sel.count).forEach(el => el.textContent = payload.count)
        document.querySelector(sel.items).innerHTML = payload.itemsHtml
        document.querySelector(sel.summary).innerHTML = payload.summaryHtml
    }

    const withBusy = async (element, action) => {
        element?.setAttribute('disabled', 'disabled')

        try {
            action()
        } catch (error) {
            notify(error.message, 'danger')
            cartRefresh(error?.cart)
        } finally {
            element?.removeAttribute('disabled')
        }
    }

    quickAdds.forEach((quickBtn) => {
        quickBtn.addEventListener('click', async function (e) {
            e.preventDefault()

            await addToCart(this, {
                product_id: parseInt(this.getAttribute('data-product-id')),
                quantity: 1
            })
        })
    })

    document.addEventListener('submit', async (e) => {
        const removeForm = e.target.closest(sel.remove)

        if (removeForm) {
            e.preventDefault()
            await withBusy(e.target, async () => {
                const {message, cart} = await http('/cart/remove', {
                    method: 'POST',
                    body: {
                        product_id: Number(removeForm.dataset.productId),
                    }
                })

                cartRefresh(cart)
                notify(message)
            })
        }

        const placeOrderForm = e.target.closest(sel.placeOrder)

        if (placeOrderForm) {
            e.preventDefault()

            await withBusy(e.target, async () => {
                const {message, cart} = await http('/orders/store', {method: 'POST'})

                cartRefresh(cart)
                modal()?.hide()
                notify(message)
            })
        }
    })

    document.addEventListener('change', async (e) => {
        const form = e.target.closest(sel.qty)

        if (!form) {
            return
        }

        await withBusy(e.target, async () => {
            try {
                const {message, cart} = await http('/cart/update', {
                    method: 'POST',
                    body: {
                        product_id: Number(form.dataset.productId),
                        quantity: Number(e.target.value)
                    }
                })

                cartRefresh(cart)
                notify(message)
            } catch (error) {
                notify(error.message, 'danger')
                cartRefresh(error?.cart)
            }
        })
    })

    document.querySelector(sel.cartBtn)
        .addEventListener('click', async (e) => {
            e.preventDefault()

            modal()?.show()

            try {
                const {cart} = await http('/cart')
                cartRefresh(cart)
            } catch (e) {
                notify(e.message, 'danger')
            }
        })
})()