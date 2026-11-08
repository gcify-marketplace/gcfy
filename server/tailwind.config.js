import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                // Gordon College green
                brand: {
                    DEFAULT: '#0B5D34',
                    50: '#EEF7F1',
                    100: '#D9EDE1',
                    200: '#B4DBC3',
                },
                'brand-light': '#A0FFAC',
                // Account role icon colors (single source of truth).
                role: {
                    buyer: '#7DD3FC', // sky-300
                    seller: '#FCD34D', // amber-300
                    vendor: '#C4B5FD', // violet-300
                    admin: '#FDA4AF', // rose-300
                    developer: '#67E8F9', // cyan-300
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
