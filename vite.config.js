import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                //css
                'node_modules/bootstrap/dist/css/bootstrap.min.css',
                'resources/css/all.css',
                'node_modules/magnific-popup/dist/magnific-popup.css',
                'node_modules/slick-slider/slick/slick.css',
                'node_modules/slick-slider/slick/slick-theme.css',
                'resources/css/nice-select.css',
                'resources/css/typography.css',
                'node_modules/aos/dist/aos.css',
                'resources/css/responsive.css',
                'resources/css/style.css',

                //js
                'resources/js/main.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});