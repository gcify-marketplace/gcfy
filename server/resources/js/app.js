import Alpine from 'alpinejs';
import toggle from './alpine/toggle';
import authSwipe from './alpine/authSwipe';
import reveal from './alpine/reveal';
import notificationsDropdown from './alpine/notifications';
import miniCart from './alpine/miniCart';

window.Alpine = Alpine;

// Register reusable components before Alpine starts.
Alpine.data('toggle', toggle);
Alpine.data('authSwipe', authSwipe);
Alpine.data('reveal', reveal);
Alpine.data('notificationsDropdown', notificationsDropdown);
Alpine.data('miniCart', miniCart);

Alpine.start();
