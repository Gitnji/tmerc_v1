import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
        './app/View/Components/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['"Source Serif 4"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                'tmerc-primary': {
                    DEFAULT: '#0B3D91',
                    hover: '#082C6B',
                },
                'tmerc-accent': '#D4A017',
                'tmerc-success': '#0F9D58',
                'tmerc-warning': '#F2A900',
                'tmerc-danger': '#C0392B',
                'tmerc-neutral': {
                    900: '#0F172A',
                    700: '#334155',
                    500: '#64748B',
                    300: '#CBD5E1',
                    100: '#F1F5F9',
                },
            },
        },
    },
    plugins: [forms, typography],
};