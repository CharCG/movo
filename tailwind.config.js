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
                display: ['"Outfit"', ...defaultTheme.fontFamily.sans],
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            backgroundColor: {
                brand: 'rgb(var(--bg-brand) / <alpha-value>)',
                'brand-hover': 'rgb(var(--bg-brand-hover) / <alpha-value>)',
                'brand-pressed': 'rgb(var(--bg-brand-pressed) / <alpha-value>)',
                'brand-subtle': 'rgb(var(--bg-brand-subtle) / <alpha-value>)',
                canvas: 'rgb(var(--bg-canvas) / <alpha-value>)',
                danger: 'rgb(var(--bg-danger) / <alpha-value>)',
                'danger-hover': 'rgb(var(--bg-danger-hover) / <alpha-value>)',
                'danger-pressed': 'rgb(var(--bg-danger-pressed) / <alpha-value>)',
                'danger-subtle': 'rgb(var(--bg-danger-subtle) / <alpha-value>)',
                disabled: 'rgb(var(--bg-disabled) / <alpha-value>)',
                muted: 'rgb(var(--bg-muted) / <alpha-value>)',
                subtle: 'rgb(var(--bg-subtle) / <alpha-value>)',
                'success-subtle': 'rgb(var(--bg-success-subtle) / <alpha-value>)',
                'warning-subtle': 'rgb(var(--bg-warning-subtle) / <alpha-value>)',
            },
            textColor: {
                brand: 'rgb(var(--text-brand) / <alpha-value>)',
                danger: 'rgb(var(--text-danger) / <alpha-value>)',
                disabled: 'rgb(var(--text-disabled) / <alpha-value>)',
                'on-brand': 'rgb(var(--text-on-brand) / <alpha-value>)',
                placeholder: 'rgb(var(--text-placeholder) / <alpha-value>)',
                primary: 'rgb(var(--text-primary) / <alpha-value>)',
                secondary: 'rgb(var(--text-secondary) / <alpha-value>)',
                success: 'rgb(var(--text-success) / <alpha-value>)',
                warning: 'rgb(var(--text-warning) / <alpha-value>)',
            },
            borderColor: {
                danger: 'rgb(var(--border-danger) / <alpha-value>)',
                disabled: 'rgb(var(--border-disabled) / <alpha-value>)',
                focus: 'rgb(var(--border-focus) / <alpha-value>)',
                hover: 'rgb(var(--border-hover) / <alpha-value>)',
                input: 'rgb(var(--border-input) / <alpha-value>)',
                selected: 'rgb(var(--border-selected) / <alpha-value>)',
                subtle: 'rgb(var(--border-subtle) / <alpha-value>)',
            },
            ringColor: {
                focus: 'rgb(var(--border-focus) / <alpha-value>)',
            },
            borderRadius: {
                sm: 'var(--radius-sm)',
                md: 'var(--radius-md)',
                lg: 'var(--radius-lg)',
                xl: 'var(--radius-xl)',
                full: 'var(--radius-full)',
            },
            fontSize: {
                'display-l': ['3rem', { lineHeight: '3.5rem', fontWeight: '700' }],
                'display-m': ['2.5rem', { lineHeight: '3rem', fontWeight: '700' }],
                'heading-1': ['2rem', { lineHeight: '2.5rem', fontWeight: '600' }],
                'heading-2': ['1.5rem', { lineHeight: '2rem', fontWeight: '600' }],
                'heading-3': ['1.25rem', { lineHeight: '1.75rem', fontWeight: '600' }],
                'body-l': ['1.125rem', { lineHeight: '1.75rem', fontWeight: '400' }],
                'body-m': ['1rem', { lineHeight: '1.5rem', fontWeight: '400' }],
                'body-m-medium': ['1rem', { lineHeight: '1.5rem', fontWeight: '500' }],
                'body-s': ['0.875rem', { lineHeight: '1.25rem', fontWeight: '400' }],
                'body-s-medium': ['0.875rem', { lineHeight: '1.25rem', fontWeight: '500' }],
                'label-m': ['0.875rem', { lineHeight: '1.25rem', fontWeight: '600' }],
                'button-l': ['1rem', { lineHeight: '1.5rem', fontWeight: '600' }],
                caption: ['0.75rem', { lineHeight: '1rem', fontWeight: '500' }],
            },
            boxShadow: {
                overlay: '0 12px 32px -8px rgb(var(--color-ink-900) / 0.14)',
                'focus-ring': '0 0 0 3px rgb(var(--ring-focus))',
            },
        },
    },

    plugins: [forms],
};
