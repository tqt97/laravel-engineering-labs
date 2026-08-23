import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [laravel({
        input: ['resources/css/lab-shell.css','resources/js/lab-shell.js','resources/css/features/tenant-config-rollout.css','resources/js/features/tenant-config-rollout.js'],
        refresh: true,
    })],
});
