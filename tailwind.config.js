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
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'palm': {
                    'green': {
                        50: '#f0f5f1',
                        100: '#dae8dc',
                        200: '#b5d1b9',
                        300: '#8bb690',
                        400: '#669b6d',
                        500: '#2F5233',
                        600: '#26422a',
                        700: '#1e3320',
                        800: '#152317',
                        900: '#0d140e',
                    },
                    'cream': {
                        50: '#fdfcfa',
                        100: '#f9f6f0',
                        200: '#f4ede1',
                        300: '#E8DCC4',
                        400: '#d9c9a8',
                        500: '#c9b68c',
                        600: '#b5a176',
                        700: '#9a8860',
                        800: '#7a6c4d',
                        900: '#5c513a',
                    },
                    'orange': {
                        50: '#fef5f1',
                        100: '#fde8dd',
                        200: '#fbd1bb',
                        300: '#f5b399',
                        400: '#E8966A',
                        500: '#e07644',
                        600: '#d15b2b',
                        700: '#b04420',
                        800: '#8f371a',
                        900: '#6f2c14',
                    },
                },
            },
            animation: {
                'fade-in': 'fadeIn 0.6s ease-in-out',
                'slide-up': 'slideUp 0.6s ease-out',
                'slide-down': 'slideDown 0.6s ease-out',
                'slide-left': 'slideLeft 0.6s ease-out',
                'slide-right': 'slideRight 0.6s ease-out',
                'scale-in': 'scaleIn 0.5s ease-out',
                'float': 'float 3s ease-in-out infinite',
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(30px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                slideDown: {
                    '0%': { transform: 'translateY(-30px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                slideLeft: {
                    '0%': { transform: 'translateX(30px)', opacity: '0' },
                    '100%': { transform: 'translateX(0)', opacity: '1' },
                },
                slideRight: {
                    '0%': { transform: 'translateX(-30px)', opacity: '0' },
                    '100%': { transform: 'translateX(0)', opacity: '1' },
                },
                scaleIn: {
                    '0%': { transform: 'scale(0.9)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-20px)' },
                },
            },
        },
    },

    plugins: [forms],
};
