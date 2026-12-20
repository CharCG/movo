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
                sans: ['"Instrument Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                canvas: 'rgb(var(--color-canvas) / <alpha-value>)',
                surface: 'rgb(var(--color-surface) / <alpha-value>)',
                ink: 'rgb(var(--color-ink) / <alpha-value>)',
                muted: 'rgb(var(--color-muted) / <alpha-value>)',
                subtle: 'rgb(var(--color-subtle) / <alpha-value>)',
                border: 'rgb(var(--color-border) / <alpha-value>)',
                'border-strong': 'rgb(var(--color-border-strong) / <alpha-value>)',
                accent: 'rgb(var(--color-accent) / <alpha-value>)',
                'accent-hover': 'rgb(var(--color-accent-hover) / <alpha-value>)',
                success: 'rgb(var(--color-success) / <alpha-value>)',
                'success-surface': 'rgb(var(--color-success-surface) / <alpha-value>)',
                warning: 'rgb(var(--color-warning) / <alpha-value>)',
                'warning-surface': 'rgb(var(--color-warning-surface) / <alpha-value>)',
                star: 'rgb(var(--color-star) / <alpha-value>)',
                danger: 'rgb(var(--color-danger) / <alpha-value>)',
                'danger-surface': 'rgb(var(--color-danger-surface) / <alpha-value>)',
            },
            fontSize: {
                'display-l': ['3.25rem', { lineHeight: '1.06', letterSpacing: '-0.03em', fontWeight: '600' }],
                'display-m': ['2.25rem', { lineHeight: '1.12', letterSpacing: '-0.025em', fontWeight: '600' }],
                'heading-1': ['1.875rem', { lineHeight: '1.18', letterSpacing: '-0.02em', fontWeight: '600' }],
                'heading-2': ['1.375rem', { lineHeight: '1.25', letterSpacing: '-0.015em', fontWeight: '600' }],
                'heading-3': ['1.125rem', { lineHeight: '1.35', letterSpacing: '-0.01em', fontWeight: '600' }],
                'body-l': ['1.0625rem', { lineHeight: '1.55', letterSpacing: '0em', fontWeight: '400' }],
                'body-m': ['0.9375rem', { lineHeight: '1.55', letterSpacing: '0em', fontWeight: '400' }],
                'body-s': ['0.875rem', { lineHeight: '1.5', letterSpacing: '0em', fontWeight: '400' }],
                label: ['0.875rem', { lineHeight: '1.35', letterSpacing: '0em', fontWeight: '500' }],
                caption: ['0.75rem', { lineHeight: '1.35', letterSpacing: '0.01em', fontWeight: '500' }],
            },
        },
    },

    plugins: [forms],
};
