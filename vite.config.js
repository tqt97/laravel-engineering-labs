import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  plugins: [laravel({
    input: [
      'resources/css/lab-shell.css',
      'resources/js/lab-shell.js',
      'resources/css/features/distributed-order.css',
      'resources/js/features/distributed-order.js',
    ],
    refresh: true,
  })],
});
