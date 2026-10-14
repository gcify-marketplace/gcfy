import Alpine from 'alpinejs';
import toggle from './alpine/toggle';

window.Alpine = Alpine;

// Register reusable components before Alpine starts.
Alpine.data('toggle', toggle);

Alpine.start();
