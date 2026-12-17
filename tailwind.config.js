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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                steel: {
                    50: '#f2f7fb',
                    100: '#e3eef7',
                    200: '#c3dced',
                    300: '#92bfde',
                    400: '#5e9ecb',
                    500: '#4682b4',
                    600: '#356997',
                    700: '#2c557b',
                    800: '#274867',
                    900: '#243d57',
                    950: '#182839',
                },
            },
        },
    },

    plugins: [forms],
};
