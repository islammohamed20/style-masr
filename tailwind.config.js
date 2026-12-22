import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
    darkMode: 'class', // enable dark mode via class
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', 'Almarai', ...defaultTheme.fontFamily.sans],
                display: ['Figtree', 'Almarai', 'sans-serif'],
                poppins: ['Figtree', 'Almarai', 'sans-serif'],
            },
            colors: {
                // These follow the light/dark mode: values are in resources/css/app.css (--c-*)
                'ink': { DEFAULT: 'rgb(var(--c-ink) / <alpha-value>)', 800: 'rgb(var(--c-ink-soft) / <alpha-value>)', 700: 'rgb(var(--c-ink-soft) / <alpha-value>)' },
                'paper': 'rgb(var(--c-paper) / <alpha-value>)', // text on top of bg-ink
                'bar': 'rgb(var(--c-bar) / <alpha-value>)', // header and footer
                'ivory': { DEFAULT: 'rgb(var(--c-page) / <alpha-value>)', 100: 'rgb(var(--c-page) / <alpha-value>)', 200: 'rgb(var(--c-fill) / <alpha-value>)' },
                'line': { DEFAULT: 'rgb(var(--c-line) / <alpha-value>)', strong: 'rgb(var(--c-line-strong) / <alpha-value>)' },
                'muted': { DEFAULT: 'rgb(var(--c-muted) / <alpha-value>)', 300: 'rgb(var(--c-muted-soft) / <alpha-value>)' },
                'bronze': { 50: '#F4F4F4', 100: '#EAEAEA', 300: '#CCCCCC', 500: '#111111', 600: '#111111', 700: '#000000' },
                'sale': { DEFAULT: '#E3002B' },
                'sand': { DEFAULT: 'rgb(var(--c-sand) / <alpha-value>)' },
                'gold': {
                    50:  '#FFF9EC',
                    100: '#F5E9C4',
                    200: '#EBD99B',
                    300: '#E0C972',
                    400: '#D6B94A',
                    500: '#C9A84C',
                    600: '#A88A3A',
                    700: '#876C28',
                    800: '#664E16',
                    900: '#453004',
                },
                'primary': {
                    50:  '#FFF9EC',
                    100: '#F5E9C4',
                    200: '#EBD99B',
                    300: '#E0C972',
                    400: '#D6B94A',
                    500: '#C9A84C',
                    600: '#A88A3A',
                    700: '#876C28',
                    800: '#664E16',
                    900: '#453004',
                },
                'teal': {
                    500: '#1A7A6E',
                },
                'surface': {
                    DEFAULT: '#FFFFFF',
                    card: '#F9F8F5',
                    dark: '#1A1A1A',
                },
                'border': {
                    DEFAULT: '#E8E6E2',
                    light: '#F0EFEB',
                },
                'text': {
                    primary: '#1A1A1A',
                    secondary: '#6B6B6B',
                    hint: '#B0AEAA',
                },
                'flash': {
                    red: '#E63946',
                },
                'success': {
                    green: '#2D6A4F',
                },
            },
            boxShadow: {
                'soft': '0 2px 8px rgba(0, 0, 0, 0.06)',
                'hover': '0 4px 12px rgba(0, 0, 0, 0.08)',
                'app-bar': '0 1px 0 #F0EFEB',
                'bottom-nav': '0 -2px 10px rgba(0, 0, 0, 0.06)',
                'card': '0 2px 8px rgba(0, 0, 0, 0.04)',
                'none': '0 0 0 transparent',
            },
            borderRadius: {
                'xs': '4px',
                'sm': '8px',
                'md': '12px',
                'lg': '16px',
                'xl': '20px',
                'pill': '9999px',
            },
            spacing: {
                '4.5': '1.125rem',
                '18': '4.5rem',
            },
        },
    },

    plugins: [
        forms,
        function({ addUtilities }) {
            const newUtilities = {
                '.line-clamp-2': {
                    overflow: 'hidden',
                    display: '-webkit-box',
                    '-webkit-box-orient': 'vertical',
                    '-webkit-line-clamp': '2',
                },
                '.scrollbar-hide': {
                    '-ms-overflow-style': 'none',
                    'scrollbar-width': 'none',
                    '&::-webkit-scrollbar': {
                        display: 'none',
                    },
                },
            }
            addUtilities(newUtilities)
        }
    ],
};
