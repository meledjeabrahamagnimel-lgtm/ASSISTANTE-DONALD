import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: ['Modules/**/resources/views/**', 'resources/views/**'],
            fonts: [
                bunny('Plus Jakarta Sans', { weights: [400, 500, 600, 700, 800] }),
                bunny('Sora', { weights: [600, 700, 800] }),
                bunny('JetBrains Mono', { weights: [500, 700] }),
                bunny('Mrs Saint Delafield', { weights: [400] }),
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
