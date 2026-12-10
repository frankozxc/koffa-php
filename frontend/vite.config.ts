import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const phpBackend = 'http://localhost:8080';
const alias = { '@': path.resolve(path.dirname(fileURLToPath(import.meta.url)), './src') };

export default defineConfig({
  plugins: [react()],
  // SPA собирается в public/spa-assets/, её index.html копируется в public/index.html.
  base: '/spa-assets/',
  resolve: { alias },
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
