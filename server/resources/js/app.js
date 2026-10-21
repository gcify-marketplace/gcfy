import Alpine from 'alpinejs';
import toggle from './alpine/toggle';
import authSwipe from './alpine/authSwipe';
import reveal from './alpine/reveal';

window.Alpine = Alpine;

// Register reusable components before Alpine starts.
Alpine.data('toggle', toggle);
Alpine.data('authSwipe', authSwipe);
Alpine.data('reveal', reveal);

Alpine.start();
