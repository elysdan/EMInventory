import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Backgrounds
                'brand-light': '#FFFFFF',
                'brand-gray': '#F4F4F4',
                // Accents
                'brand-primary': '#15549A',
                'brand-accent': '#3181FF',
                // Texts
                'brand-dark': '#333333',
            }
        },
    },

    plugins: [forms],
};
