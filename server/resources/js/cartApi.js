// Cart buttons save changes on the server (carts / cart_items) through the shared helper in api.js.
import { send } from './api';

export default {
    add: (productId, quantity = 1) => send('POST', '/cart/items', { product_id: productId, quantity }),
    update: (cartItemId, quantity) => send('PATCH', `/cart/items/${cartItemId}`, { quantity }),
    remove: (cartItemId) => send('DELETE', `/cart/items/${cartItemId}`),
};
