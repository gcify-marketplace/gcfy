import Alpine from 'alpinejs';
import toggle from './alpine/toggle';
import authSwipe from './alpine/authSwipe';

window.Alpine = Alpine;

// Register reusable components before Alpine starts.
Alpine.data('toggle', toggle);
Alpine.data('authSwipe', authSwipe);

Alpine.start();
