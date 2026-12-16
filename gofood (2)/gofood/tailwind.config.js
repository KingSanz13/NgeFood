import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Models/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                // Biru denim modern sebagai fondasi brand yang elegan
                denim: {
                    50: '#f4f7fb',
                    100: '#e6edf6',
                    200: '#cddbec',
                    300: '#a9c0dd',
                    400: '#7f9fcb',
                    500: '#5b7fb5',
                    600: '#46679b',
                    700: '#385481',
                    800: '#2c4060',
                    900: '#1b2840',
                    950: '#11192a',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'soft': '0 4px 20px -2px rgba(27, 40, 64, 0.06), 0 2px 6px -1px rgba(27, 40, 64, 0.04)',
                'card': '0 10px 30px -5px rgba(27, 40, 64, 0.08), 0 4px 12px -2px rgba(27, 40, 64, 0.04)',
                'glow': '0 12px 28px -6px rgba(56, 84, 129, 0.35)',
            },
        },
    },

    plugins: [forms],
};
