import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * Design system BZ Homewear
 * ─────────────────────────
 * cream  : fonds chaleureux (≈ 55 %)        #FBF7F1
 * sand   : beige sable, surfaces & accents  #ECC19C
 * camel  : camel doux, détails              #D9AA80
 * sage   : vert sauge, accents apaisants    #A9C8BE
 * primary: turquoise profond, interactions  #1E847F  (≈ 10-15 %, jamais en grands aplats)
 * ink    : noir élégant & neutres de texte  #171717 (texte secondaire #716D71, bordures #E6D9D2)
 * Les mêmes valeurs sont exposées en variables CSS (--bz-*) dans resources/css/app.css.
 *
 * Contrastes (WCAG AA) : texte courant en ink-700+ ; texte secondaire en ink-500 minimum ;
 * liens / petits textes turquoise en primary-700 ; boutons : blanc sur primary-500 (4,5:1).
 */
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
                    50: '#EEF7F6',
                    100: '#D6ECE9',
                    200: '#AFD9D4',
                    300: '#7EBFB9',
                    400: '#4AA29C',
                    500: '#1E847F',
                    600: '#19726E',
                    700: '#165F5B',
                    800: '#134C49',
                    900: '#103E3C',
                    DEFAULT: '#1E847F',
                },
                cream: {
                    50: '#FFFDFA',
                    100: '#FBF7F1',
                    200: '#F5EEE4',
                    300: '#EDE2D4',
                    DEFAULT: '#FBF7F1',
                },
                sand: {
                    50: '#FCF5EE',
                    100: '#F8E9DB',
                    200: '#F3D7BE',
                    300: '#ECC19C',
                    400: '#E3B18A',
                    DEFAULT: '#ECC19C',
                },
                camel: {
                    100: '#F4E6D8',
                    200: '#EBD0B5',
                    300: '#D9AA80',
                    500: '#C08D63',
                    600: '#A0714A',
                    700: '#7E5737',
                    DEFAULT: '#D9AA80',
                },
                sage: {
                    50: '#F2F7F5',
                    100: '#E3EEEA',
                    200: '#CCE0D9',
                    300: '#A9C8BE',
                    500: '#6F978B',
                    600: '#557A6F',
                    700: '#3F5D54',
                    DEFAULT: '#A9C8BE',
                },
                line: '#E6D9D2',
                ink: {
                    50: '#F7F4F0',
                    100: '#EEE5DF',
                    200: '#E6D9D2',
                    300: '#CBC2B7',
                    400: '#A39A90',
                    500: '#716D71',
                    600: '#5A544E',
                    700: '#403C38',
                    800: '#262423',
                    900: '#171717',
                    DEFAULT: '#171717',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                '2xs': ['0.6875rem', { lineHeight: '1rem' }],
            },
            letterSpacing: {
                eyebrow: '0.18em',
            },
            borderRadius: {
                '4xl': '2rem',
            },
            boxShadow: {
                soft: '0 1px 2px rgba(23, 23, 23, 0.04), 0 4px 16px -6px rgba(23, 23, 23, 0.08)',
                lift: '0 2px 4px rgba(23, 23, 23, 0.04), 0 18px 40px -16px rgba(23, 23, 23, 0.18)',
                ring: '0 0 0 1px rgba(23, 23, 23, 0.06)',
            },
            transitionTimingFunction: {
                soft: 'cubic-bezier(.22,.61,.36,1)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(14px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
            },
            animation: {
                'fade-up': 'fade-up .7s cubic-bezier(.22,.61,.36,1) both',
                'fade-in': 'fade-in .6s ease-out both',
            },
        },
    },

    plugins: [forms],
};
