import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                google('Libre Baskerville', {
                    weights: [700],
                    alias: 'libre-baskerville',
                    display: 'swap',
                }),
                google('Lato', {
                    weights: [400, 700],
                    alias: 'lato',
                    display: 'swap',
                }),
                google('Spline Sans Mono', {
                    weights: [500],
                    alias: 'spline-sans-mono',
                    display: 'swap',
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
