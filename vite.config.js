// vite.config.js

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [/* tus archivos */],
            refresh: true,
        }),
    ],
    // ⬇️ SECCIÓN VITAL PARA DOCKER
    server: {
        // Indica a Vite que escuche en todas las interfaces (0.0.0.0)
        host: '0.0.0.0', 
        hmr: {
            // Este es el host que tu NAVEGADOR usará para conectarse al HMR (tu máquina)
            host: 'localhost', 
            clientPort: 5173,
        },
    },
});