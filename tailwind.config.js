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
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#6C5DD3',
                secondary: '#FF754C',
                accent: '#3F8CFF',
                dark: '#11142D',
                light: '#F7F7F7',
                'brand-purple': '#6C5DD3',
                'brand-orange': '#FF754C',
                'brand-blue': '#3F8CFF',
            },
            borderRadius: {
                '3xl': '1.5rem',
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            boxShadow: {
                'premium': '0 20px 50px rgba(108, 93, 211, 0.15)',
                'glass': '0 8px 32px 0 rgba(31, 38, 135, 0.07)',
            },
            backdropBlur: {
                xs: '2px',
            }
        },
    },

    plugins: [forms],
};
