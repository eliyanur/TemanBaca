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
                inknut: ['"Inknut Antiqua"', 'serif'],
            },
            colors: {
                primary: '#84B179',
                primaryDark: '#A2CB8B',
                cream: '#E8F5BD',
            },
        },
    },

    plugins: [forms],
};
