import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [laravel({
        input: ['resources/css/lab-shell.css','resources/js/lab-shell.js','resources/css/features/async-search-index.css','resources/js/features/async-search-index.js'],
        refresh: true,
    })],
});
