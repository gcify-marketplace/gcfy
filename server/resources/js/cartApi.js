// Small helper the cart buttons call to save changes on the server (carts / cart_items).
// Laravel puts its CSRF token in the XSRF-TOKEN cookie; sending it back as the
// X-XSRF-TOKEN header proves the request came from our own pages.
function xsrfToken() {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
}

async function send(method, url, body) {
    const response = await fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-XSRF-TOKEN': xsrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
        body: body ? JSON.stringify(body) : undefined,
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        // Laravel validation errors come back as { message, errors: { field: [..] } }.
        const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
        throw new Error(firstError || data.message || 'Something went wrong. Please try again.');
    }

    return data;
}

export default {
    add: (productId, quantity = 1) => send('POST', '/cart/items', { product_id: productId, quantity }),
    update: (cartItemId, quantity) => send('PATCH', `/cart/items/${cartItemId}`, { quantity }),
    remove: (cartItemId) => send('DELETE', `/cart/items/${cartItemId}`),
};
