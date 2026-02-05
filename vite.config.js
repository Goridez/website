import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        tailwindcss(),
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
       
    ],
     build: {
        chunkSizeWarningLimit: 1000, 
        rollupOptions: {
            output: {
                manualChunks: { 
                    lodash: ['lodash'],
                    preline: ['preline'],
                    datatables: ['datatables.net-dt'],
                    apexcharts: ['apexcharts'],
                    sweetalert: ['sweetalert2']
                }
            }
        }
    }
});
