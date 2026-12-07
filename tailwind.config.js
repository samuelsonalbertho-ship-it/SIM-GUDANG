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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                sim: {
                    bg: '#F4F5F7',
                    surface: '#FFFFFF',
                    sidebar: '#18181B',
                    text: '#111827',
                    muted: '#6B7280',
                    border: '#E5E7EB',
                    'border-subtle': '#F0F1F3',
                    primary: '#111111',
                    'primary-hover': '#27272A',
                    danger: '#DC2626',
                    ring: '#93C5FD',
                },
            },
            borderRadius: {
                control: '6px',
                card: '10px',
                modal: '12px',
            },
        },
    },

    plugins: [forms],
};
