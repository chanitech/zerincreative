import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Brand typefaces – downloaded at build time and self-hosted from /public/build.
            fonts: [
                // Body copy
                google('DM Sans', {
                    weights: [400, 500, 600, 700],
                    preload: [{ weight: 400 }],
                }),
                // Labels, wordmark and accent headings ("Selected Work")
                google('Montserrat', {
                    weights: [500, 600, 700, 800],
                    preload: false,
                }),
                // Section headings ("Brand Identity & Graphic Design.") and italic intros
                google('Source Serif 4', {
                    weights: [400, 600, 700],
                    styles: ['normal', 'italic'],
                    preload: [{ weight: 700, style: 'normal' }],
                }),
                // Elegant display serif ("Zarin Creative", pull quotes)
                google('Cormorant Garamond', {
                    weights: [600, 700],
                    styles: ['normal', 'italic'],
                    preload: false,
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
