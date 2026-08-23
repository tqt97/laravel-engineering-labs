import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  plugins: [laravel({
    input: [
      'resources/css/lab-shell.css',
      'resources/js/lab-shell.js',
      'resources/css/features/zero-downtime-migration.css',
      'resources/js/features/zero-downtime-migration.js',
    ],
    refresh: true,
  })],
});
