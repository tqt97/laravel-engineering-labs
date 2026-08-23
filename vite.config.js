import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  plugins: [laravel({
    input: [
      'resources/css/lab-shell.css',
      'resources/js/lab-shell.js',
      'resources/css/features/api-versioning.css',
      'resources/js/features/api-versioning.js',
    ],
    refresh: true,
  })],
});
