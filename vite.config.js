import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [laravel({
        input: ['resources/css/lab-shell.css','resources/js/lab-shell.js','resources/css/features/inventory-transfer.css','resources/js/features/inventory-transfer.js'],
        refresh: true,
    })],
});
