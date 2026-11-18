import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            // Ignore non-frontend folders and Windows/Office temp lock files (mso*.tmp, ~$*) to prevent EBUSY crashes
            ignored: [
                /[\\/]docs[\\/]/,
                /[\\/]storage[\\/]/,
                /[\\/]scratch[\\/]/,
                /[\\/]\.agents[\\/]/,
                /[\\/]ai_services[\\/]/,
                /\.tmp$/i,
                /desktop\.ini$/i,
                /[\\/]~\$/,
            ],
        },
    },
});
