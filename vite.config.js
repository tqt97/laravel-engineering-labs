import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  plugins: [laravel({
    input: [
      'resources/css/lab-shell.css',
      'resources/js/lab-shell.js',
      'resources/css/features/shopping-cart.css',
      'resources/js/features/shopping-cart.js',
    ],
    refresh: true,
  })],
});
