import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Brand typefaces – downloaded at build time and self-hosted from /public/build.
            fonts: [
                google('DM Sans', { weights: [400, 600, 700], preload: [{ weight: 400 }] }),
                google('Space Grotesk', { weights: [600, 700], preload: [{ weight: 700 }] }),
            ],
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
