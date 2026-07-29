(() => {
    const stack = document.querySelector('[data-toast-stack]')

    window.notify = (message, type = 'success') => {
        if (!stack || !message) {
            return
        }

        const toast = document.createElement('div')
        toast.className = `alert alert-${type} alert-dismissible fade show shadow-sm`
        toast.setAttribute('role', 'alert')
        toast.innerHTML = `
            <span>${message}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `

        stack.append(toast)

        setTimeout(() => {
            toast.classList.remove('show')
            toast.addEventListener('transitionend', () => toast.remove(), {once: true})
            // fallback in case the transition never fires (reduced motion, hidden tab)
            setTimeout(() => toast.remove(), 500)
        }, 3000)
    }
})()