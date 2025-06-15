<<<<<<< HEAD
import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";
=======
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb

export default defineConfig({
    plugins: [
        laravel({
<<<<<<< HEAD
            input: ["resources/css/app.css", "resources/js/app.js"],
=======
            input: ['resources/css/app.css', 'resources/js/app.js'],
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
            refresh: true,
        }),
        tailwindcss(),
    ],
});
