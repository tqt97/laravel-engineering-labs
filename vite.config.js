import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  plugins: [laravel({
    input: [
      'resources/css/lab-shell.css',
      'resources/js/lab-shell.js',
      'resources/css/features/soft-delete-lifecycle.css',
      'resources/js/features/soft-delete-lifecycle.js',
    ],
    refresh: true,
  })],
});
