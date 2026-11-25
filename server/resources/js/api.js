// Shared helper for pages that save to the server with fetch (cart, Seller/Vendor Hub forms, chat ...).
// Laravel puts its CSRF token in the XSRF-TOKEN cookie; sending it back as the
// X-XSRF-TOKEN header proves the request came from our own pages.
//
//   window.gcfyApi.send('POST', '/seller/promotions', { name: 'Promo' }).then((data) => ...)
//   window.gcfyApi.send('POST', '/profile/update-avatar', formData)   // FormData = file upload
//
// Resolves with the JSON body; rejects with an Error whose message is the first validation
// error (or the server message) so pages can show it in a toast.
function xsrfToken() {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
}

export async function send(method, url, body) {
    const isForm = typeof FormData !== 'undefined' && body instanceof FormData;
    const headers = {
        Accept: 'application/json',
        'X-XSRF-TOKEN': xsrfToken(),
        'X-Requested-With': 'XMLHttpRequest',
    };
    if (body && !isForm) headers['Content-Type'] = 'application/json';

    // PHP only reads multipart bodies on POST, so file uploads send PATCH/PUT as POST + _method.
    let realMethod = method;
    if (isForm && method !== 'POST' && method !== 'GET') {
        body.append('_method', method);
        realMethod = 'POST';
    }

    const response = await fetch(url, {
        method: realMethod,
        headers,
        credentials: 'same-origin',
        body: body ? (isForm ? body : JSON.stringify(body)) : undefined,
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        // Laravel validation errors come back as { message, errors: { field: [..] } }.
        const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
        const error = new Error(firstError || data.message || 'Something went wrong. Please try again.');
        error.errors = data.errors || {};
        error.status = response.status;
        throw error;
    }

    return data;
}

export default { send };
