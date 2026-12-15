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
            colors: {
                primary: {
                    50: '#FEF4EE',
                    100: '#FDE7DC',
                    200: '#F9C9B4',
                    300: '#F4A583',
                    400: '#EF8152',
                    500: '#E8622A',
                    600: '#D14E19',
                    700: '#AD3D14',
                    800: '#8A3217',
                    900: '#702C16',
                },
                rose: {
                    50: '#FEF5F7',
                    100: '#FCE4EA',
                    200: '#F8CCD7',
                    300: '#F2A6B8',
                    400: '#EA8099',
                    500: '#DD5A7B',
                    600: '#C43F62',
                },
                sand: {
                    50: '#FFFCF8',
                    100: '#FBF4EC',
                    200: '#F5E7D7',
                    300: '#EFD9C3',
                    400: '#DDBB9A',
                    500: '#B07A52',
                    600: '#8A6F60',
                    700: '#5E4636',
                    800: '#3B2A20',
                    900: '#2A1D16',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                '4xl': '2rem',
            },
            boxShadow: {
                soft: '0 4px 20px -4px rgba(232, 98, 42, 0.12)',
                cosy: '0 12px 40px -12px rgba(59, 42, 32, 0.18)',
            },
            backgroundImage: {
                'brand-gradient': 'linear-gradient(120deg, #E8622A 0%, #EF7F5E 45%, #F2A6B8 100%)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'fade-up': 'fade-up .5s ease-out both',
            },
        },
    },

    plugins: [forms],
};
