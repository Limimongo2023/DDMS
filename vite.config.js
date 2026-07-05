import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    build: {
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true, // Remove console.logs
                drop_debugger: true, // Remove debuggers
                pure_funcs: ['console.log'], // Remove console.log
            },
            mangle: true, // Mangle variable names
            output: {
                comments: false, // Remove comments
            },
        },
        rollupOptions: {
            output: {
                compact: true, // Compact output
            },
        },
    },
});