import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

const phpBackend = 'http://localhost:8080';

export default defineConfig({
  plugins: [react()],
  // SPA собирается в public/spa-assets/, её index.html копируется в public/index.html.
  base: '/spa-assets/',
  build: {
    outDir: '../public/spa-assets',
    emptyOutDir: true,
  },
  server: {
    port: 5174,
    proxy: {
      '/api': phpBackend,
      '/photos': phpBackend,
      '/assets': phpBackend,
    },
  },
});
