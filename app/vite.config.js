import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Self-hosted at build time: no request to Google from the visitor's browser.
            fonts: [
                google('Special Elite', { alias: 'typewriter', fallbacks: ['Courier New', 'monospace'] }),
                google('UnifrakturMaguntia', { alias: 'fraktur', fallbacks: ['serif'] }),
                google('IM Fell English', { alias: 'fell', fallbacks: ['serif'] }),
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
