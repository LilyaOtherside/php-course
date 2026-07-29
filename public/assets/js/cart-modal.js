(() => {
    const sel = {
        quickAdd: '[data-add-to-cart]'
    }

    const quickAdds = document.querySelectorAll(sel.quickAdd)

    const addToCart = async (button, body) => {
        button.setAttribute('disabled', 'disabled')

        try {
            const {message} = await http('/cart/add', {method: 'POST', body})

            notify(message)

            return true
        } catch (error) {
            notify(error.message, 'danger')

            return false
        } finally {
            button.removeAttribute('disabled')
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
})()