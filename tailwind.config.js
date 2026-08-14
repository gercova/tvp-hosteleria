import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50:  '#eef7ff',
                    100: '#d9ecff',
                    200: '#bcdcff',
                    300: '#8fc6ff',
                    400: '#5aa4ff',
                    500: '#3582ff',
                    600: '#1e62f5',
                    700: '#184ce0',
                    800: '#1740b4',
                    900: '#1a3c8e',
                    950: '#15265a',
                },
                accent: {
                    50:  '#fff8eb',
                    100: '#ffeac6',
                    200: '#ffd388',
                    300: '#ffb84a',
                    400: '#ff9d20',
                    500: '#f97e07',
                    600: '#dd5d02',
                    700: '#b74106',
                    800: '#94320c',
                    900: '#7a2a0d',
                },
            },
            boxShadow: {
                'soft': '0 2px 8px -1px rgba(0,0,0,.06), 0 8px 24px -4px rgba(0,0,0,.08)',
                'card': '0 1px 2px 0 rgba(0,0,0,.04), 0 4px 16px -2px rgba(0,0,0,.06)',
            },
        },
    },
    plugins: [forms],
};
