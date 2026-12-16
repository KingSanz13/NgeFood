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
                leaf: {
                    50: '#F8FAF5',
                    100: '#EDF4E5',
                    300: '#B9D98B',
                    400: '#99C65B',
                    500: '#80B93F',
                    600: '#80B93F',
                    700: '#6FA332',
                    800: '#527C28',
                    900: '#36561D',
                },
                cream: {
                    50: '#fffefa',
                    100: '#fbf9ed',
                    200: '#f4efd3',
                },
                orange: {
                    400: '#ffae35',
                    500: '#f59a24',
                    600: '#dc7b12',
                },
                // Legacy denim classes map to the current leaf-green design tokens.
                denim: {
                    50: '#F8FAF5',
                    100: '#E8EFE0',
                    200: '#D6E2CB',
                    300: '#B7CDA6',
                    400: '#8EAD76',
                    500: '#80B93F',
                    600: '#80B93F',
                    700: '#80B93F',
                    800: '#6FA332',
                    900: '#1A1A1A',
                    950: '#1A1A1A',
                },
            },
            fontFamily: {
                poppins: ['Poppins', 'sans-serif'],
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'soft': '0 10px 30px rgba(0, 0, 0, 0.05)',
                'card': '0 10px 30px rgba(0, 0, 0, 0.06)',
                'glow': '0 12px 28px -6px rgba(128, 185, 63, 0.28)',
            },
        },
    },

    plugins: [forms],
};
