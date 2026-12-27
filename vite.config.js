import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/mainStyle.scss',
                'resources/css/authenty_style.scss',
                'resources/css/settings_style.scss',
                'resources/css/profile_style.scss',
                'resources/css/eventsStyle.scss',
                'resources/css/calendar.scss',
                'resources/js/main.js',
                'resources/js/settings.js',
                'resources/js/profile_style.js',
                'resources/js/events.js',
                'resources/js/calendar-site.js',
                'resources/js/ujs/cs.js',
                'resources/js/ujs/scene.js',
                'resources/js/ujs/txt.js',
                'resources/js/ujs/profile.js',
                'resources/js/ujs/scene-Anm.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
