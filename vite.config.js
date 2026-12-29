import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/landing.css', 'resources/css/halaman.css', 'resources/js/landing.js', 'resources/js/halaman.js'],
            refresh: true,
            fonts: [
                google('Prata', {
                    weights: [400],
                }),
                google('Manrope', {
                    weights: [400, 500, 600, 700],
                    preload: [{ weight: 400 }],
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
