
window.http = async (url, {method = 'GET', body = null} = {}) => {
    const headers = {'X-Requested-With': 'XMLHttpRequest'}

    if (body) {
        headers['Content-Type'] = 'application/json'
    }

    const response = await fetch(url, {
        method,
        headers,
        body: body ? JSON.stringify(body) : null,
        credentials: 'same-origin'
    })

    const data = await response.json().catch(() => ({}))

    if (!response.ok) {
        const error = new Error(data.message || 'Smth went wrong')
        error.status = response.status
        error.payload = data
        throw error
    }

    return data
}
