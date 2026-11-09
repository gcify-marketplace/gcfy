import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import toggle from './alpine/toggle';
import authSwipe from './alpine/authSwipe';
import reveal from './alpine/reveal';
import notificationsDropdown from './alpine/notifications';
import miniCart from './alpine/miniCart';
import navbarDropdown from './alpine/navbarDropdown';
import './page-transition';

window.Alpine = Alpine;

// Register reusable components before Alpine starts.
Alpine.plugin(collapse);
Alpine.data('toggle', toggle);
Alpine.data('authSwipe', authSwipe);
Alpine.data('reveal', reveal);
Alpine.data('notificationsDropdown', notificationsDropdown);
Alpine.data('miniCart', miniCart);
Alpine.data('navbarDropdown', navbarDropdown);

Alpine.start();
