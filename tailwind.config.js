import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
        darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                blossom: '#F8BBD0',
                rose: {
                    DEFAULT: '#F06292',
                    50: '#FDE7EF',
                    100: '#FBCFE0',
                    200: '#F8A0C1',
                    300: '#F672A3',
                    400: '#F35384',
                    500: '#F06292',
                    600: '#D95080',
                    700: '#B04267',
                    800: '#87334E',
                    900: '#5E2536',
                },
                mulberry: '#9C27B0',
                plum: {
                    DEFAULT: '#4A1D4E',
                    50: '#F6EFF8',
                    100: '#EBDCF0',
                    200: '#D4B4E0',
                    300: '#BC8CD1',
                    400: '#A565C2',
                    500: '#8D3DB3',
                    600: '#692E83',
                    700: '#4A1D4E',
                    800: '#331339',
                    900: '#1D0B22',
                },
                ivory: '#FFF7FB',
                midnight: '#1A1024',
                mint: '#A5F2D3',
                amber: '#FFC86B',
            },
            fontFamily: {
                sans: ['"Nunito Sans"', ...defaultTheme.fontFamily.sans],
                heading: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
                script: ['"Great Vibes"', 'cursive'],
            },
            boxShadow: {
                glow: '0 20px 60px rgba(240, 98, 146, 0.18)',
                card: '0 24px 50px rgba(74, 29, 78, 0.08)',
            },
            borderRadius: {
                xl: '1.25rem',
                '2xl': '1.75rem',
            },
            backgroundImage: {
                'gradient-rose': 'linear-gradient(135deg, #F06292 0%, #9C27B0 100%)',
                'gradient-blossom': 'linear-gradient(135deg, #F8BBD0 0%, #F06292 100%)',
                'gradient-midnight': 'linear-gradient(135deg, #1A1024 0%, #4A1D4E 100%)',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-8px)' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '200% 0' },
                    '100%': { backgroundPosition: '-200% 0' },
                },
            },
            animation: {
                float: 'float 6s ease-in-out infinite',
                shimmer: 'shimmer 2s linear infinite',
            },
        },
    },

    plugins: [forms],
};
