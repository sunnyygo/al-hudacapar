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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                'body': [
                    'Inter', 
                    'ui-sans-serif', 
                    'system-ui', 
                    '-apple-system', 
                    'system-ui', 
                    'Segoe UI', 
                    'Roboto', 
                    'Helvetica Neue', 
                    'Arial', 
                    'Noto Sans', 
                    'sans-serif', 
                    'Apple Color Emoji', 
                    'Segoe UI Emoji', 
                    'Segoe UI Symbol', 
                    'Noto Color Emoji'
                ],
                    'sans': [
                    'Inter', 
                    'ui-sans-serif', 
                    'system-ui', 
                    '-apple-system', 
                    'system-ui', 
                    'Segoe UI', 
                    'Roboto', 
                    'Helvetica Neue', 
                    'Arial', 
                    'Noto Sans', 
                    'sans-serif', 
                    'Apple Color Emoji', 
                    'Segoe UI Emoji', 
                    'Segoe UI Symbol', 
                    'Noto Color Emoji'
                ]
            },
            colors: {
                primary: {"50":"#eff6ff","100":"#dbeafe","200":"#bfdbfe","300":"#93c5fd","400":"#60a5fa","500":"#3b82f6","600":"#2563eb","700":"#1d4ed8","800":"#1e40af","900":"#1e3a8a","950":"#172554"},
                nu: {
                        green: '#019147',
                        light: '#E6F4EA',
                        black: '#121413',
                        gold: '#D1A029',
                        gray: '#646464',
                        text: '#374151',
                },
            },
            backgroundImage: {
                'prayer-pattern': "url(\"data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 400'><defs><pattern id='bg_pattern' width='200' height='200' patternUnits='userSpaceOnUse'><ellipse cx='100' cy='100' rx='30' ry='80' transform='rotate(135 100 100)' fill='none' stroke='%2370ad8d' stroke-width='6' opacity='0.25'/><ellipse cx='100' cy='100' rx='30' ry='80' transform='rotate(45 100 100)' fill='none' stroke='%2370ad8d' stroke-width='6' opacity='0.25'/><ellipse cx='100' cy='100' rx='30' ry='80' fill='none' stroke='%2370ad8d' stroke-width='6' opacity='0.25'/><ellipse cx='100' cy='100' rx='80' ry='30' fill='none' stroke='%2370ad8d' stroke-width='6' opacity='0.25'/></pattern></defs><rect width='100%' height='100%' fill='url(%23bg_pattern)' opacity='0.25'/></svg>\")",
            },
        },
    },

    plugins: [forms],
};
