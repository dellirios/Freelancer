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
        host: '0.0.0.0',
        port: 5173,
        hmr: {
            host: 'facilitaweb.com.br',
            protocol: 'ws'
        },
        cors: {
            origin: [
                'https://facilitaweb.com.br',
                'https://crm.jointeam.com.br',
                'http://localhost:8000',
                'http://127.0.0.1:8000'
            ],
            credentials: true
        }
    },
});
