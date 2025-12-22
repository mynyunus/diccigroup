import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    build: {
        // Production optimizations
        minify: 'esbuild',
        cssMinify: true,
        sourcemap: false, // Disable sourcemaps in production for smaller builds
        rollupOptions: {
            output: {
                // Optimize chunk splitting
                manualChunks: {
                    vendor: ['axios'],
                },
                // Optimize asset file names
                assetFileNames: 'assets/[name]-[hash][extname]',
                chunkFileNames: 'assets/[name]-[hash].js',
                entryFileNames: 'assets/[name]-[hash].js',
            },
        },
        // Increase chunk size warning limit
        chunkSizeWarningLimit: 1000,
        // Enable compression
        reportCompressedSize: true,
    },
});
