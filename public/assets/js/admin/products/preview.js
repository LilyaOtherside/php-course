const selectors = {
    input: 'thumbnail',
    preview: 'thumbnail-preview',
    wrapper: 'thumbnail-wrapper'
}

document.getElementById(selectors.input)
    .addEventListener('change', function () {
        const file = this.files?.[0]

        if (!file) return

        const reader = new FileReader()
        reader.onload = (e) => {
            const preview = document.getElementById(selectors.preview)
            preview.setAttribute('src', e.target.result)

            const wrapper  = document.getElementById(selectors.wrapper)
            wrapper.classList.remove('d-none')
        }
        reader.readAsDataURL(file)
    })
