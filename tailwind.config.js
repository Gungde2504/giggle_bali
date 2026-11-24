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
                surface: '#FFFFFF',
                page: '#F8FAFC',
                brand: {
                    DEFAULT: '#3B82F6',
                    glow: 'rgba(59, 130, 246, 0.22)',
                },
                indigo: '#6366F1',
                accent: '#8B5CF6',
                ink: '#0F172A',
                subtle: '#64748B',
                line: '#E2E8F0',
                success: '#16A34A',
                warning: '#D97706',
                danger: '#DC2626',
            },
            backgroundImage: {
                'gradient-primary': 'linear-gradient(135deg, #3B82F6 0%, #6366F1 50%, #8B5CF6 100%)',
            },
            boxShadow: {
                card: '0 1px 2px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.06)',
                'glow-sm': '0 8px 24px rgba(59, 130, 246, 0.18)',
                'glow-md': '0 10px 30px rgba(59, 130, 246, 0.28)',
            },
            keyframes: {
                shimmer: {
                    '100%': { transform: 'translateX(100%)' },
                },
                'fade-slide-up': {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                shimmer: 'shimmer 1.5s infinite',
                'fade-slide-up': 'fade-slide-up 300ms ease-out both',
            },
        },
    },

    plugins: [forms],
};
