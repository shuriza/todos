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
            boxShadow: {
                soft: '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 1px 3px 0 rgb(15 23 42 / 0.06)',
                card: '0 1px 3px 0 rgb(15 23 42 / 0.05), 0 12px 28px -16px rgb(15 23 42 / 0.14)',
                pop: '0 4px 6px -2px rgb(15 23 42 / 0.06), 0 20px 44px -16px rgb(15 23 42 / 0.24)',
            },
            borderRadius: {
                '2.5xl': '1.25rem',
            },
        },
    },

    plugins: [forms],
};
