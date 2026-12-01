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
            plmun: {
                50:  '#f0f9f2',
                100: '#dcf1e1',
                200: '#bbe2c6',
                300: '#8ecda3',
                400: '#5bb27a',
                500: '#36965b',
                600: '#247a46',
                700: '#1d6139',
                800: '#1a4e30',
                900: '#164129',
                950: '#0a2415',
            },
            gold: '#F5C518',
        },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
