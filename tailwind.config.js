import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Poppins', 'Manrope', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Paleta de cores premium para o sistema
                primary: {
                    50: '#FFF7F5',
                    100: '#FFEDE8',
                    200: '#FFD4C4',
                    300: '#FFB8A0',
                    400: '#FF9C7C',
                    500: '#FF8C6B', // Cor principal laranja/pêssego
                    600: '#E6704A',
                    700: '#CC5429',
                    800: '#B33808',
                    900: '#991C00',
                },
                // Cores personalizadas para modo claro e escuro
                background: {
                    DEFAULT: '#F9F9F9', // Modo claro
                    dark: '#1A1A1A',    // Modo escuro
                },
                card: {
                    DEFAULT: '#FFFFFF', // Modo claro
                    dark: '#262626',    // Modo escuro
                },
                'text-primary': {
                    DEFAULT: '#333333', // Modo claro
                    dark: '#F3F4F6',    // Modo escuro
                },
                'text-secondary': {
                    DEFAULT: '#6B6B6B', // Modo claro
                    dark: '#A0A0A0',    // Modo escuro
                },
                'primary-accent': '#FF8C6B', // Laranja/pêssego
                'border-soft': {
                    DEFAULT: '#E0E0E0', // Modo claro
                    dark: '#373737',    // Modo escuro
                },
                neutral: {
                    50: '#F9F9F9',  // Fundo principal
                    100: '#F5F5F5',
                    200: '#E5E5E5',
                    300: '#D4D4D4',
                    400: '#A3A3A3',
                    500: '#737373',
                    600: '#525252',
                    700: '#404040',
                    800: '#262626',
                    900: '#171717',
                },
                warm: {
                    50: '#FEFCFB',
                    100: '#FDF8F6',
                    200: '#F7EDEA',
                    300: '#F0E2DD',
                    400: '#E8D5CE',
                    500: '#DFC7BE', // Bege claro para containers
                    600: '#D4B5A8',
                    700: '#C8A392',
                    800: '#BC917C',
                    900: '#B07F66',
                }
            },
            boxShadow: {
                'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                'soft-md': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                'soft-lg': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
                'premium': '0 4px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 30px -5px rgba(0, 0, 0, 0.04)',
            },
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'slide-up': 'slideUp 0.3s ease-out',
                'scale-in': 'scaleIn 0.2s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(10px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                scaleIn: {
                    '0%': { transform: 'scale(0.95)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
            },
        },
    },

    plugins: [forms],
};
