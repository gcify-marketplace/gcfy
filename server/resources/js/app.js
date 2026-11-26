import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import authSwipe from './alpine/authSwipe';
import reveal from './alpine/reveal';
import typewriter from './alpine/typewriter';
import typewriterOnce from './alpine/typewriterOnce';
import notificationsDropdown from './alpine/notifications';
import miniCart from './alpine/miniCart';
import navbarDropdown from './alpine/navbarDropdown';
import uiSelect from './alpine/uiSelect';
import chat from './alpine/chat';
import helpbot from './alpine/helpbot';
import './page-transition';
import cartApi from './cartApi';
import api from './api';

window.Alpine = Alpine;
window.gcfyCart = cartApi;
window.gcfyApi = api;

document.addEventListener('alpine:init', () => {
    Alpine.store('support', {
        search: '',
        category: 'all',
        matches(text) {
            const q = this.search.trim().toLowerCase();
            return !q || String(text).toLowerCase().includes(q);
        },
    });
});

// Register reusable components before Alpine starts.
Alpine.plugin(collapse);
Alpine.data('authSwipe', authSwipe);
Alpine.data('reveal', reveal);
Alpine.data('typewriter', typewriter);
Alpine.data('typewriterOnce', typewriterOnce);
Alpine.data('notificationsDropdown', notificationsDropdown);
Alpine.data('miniCart', miniCart);
Alpine.data('navbarDropdown', navbarDropdown);
Alpine.data('uiSelect', uiSelect);
Alpine.data('chatBox', chat);
Alpine.data('helpbot', helpbot);

Alpine.start();
