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
                navy: {
                    DEFAULT: '#0B3478',
                    50: '#EEF3FA',
                    100: '#D8E3F4',
                    200: '#B0C6E8',
                    700: '#0D3F8F',
                    800: '#082659',
                    900: '#061D45',
                },
                karvio: {
                    bg: '#F7F9FA',
                    surface: '#FFFFFF',
                    border: '#E2E8ED',
                    icon: '#EEF1F4',
                    muted: '#5A6B85',
                    success: '#1B8A4E',
                    warning: '#E08A1E',
                    danger: '#DC4B33',
                },
            },
            borderWidth: {
                '1.5': '1.5px',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Space Grotesk', 'Inter', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
        },
    },

    plugins: [forms],
};
