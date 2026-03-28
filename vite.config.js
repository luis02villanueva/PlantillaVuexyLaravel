import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import path from "path";
export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            "@": path.resolve(__dirname, "resources"),
            jquery: path.resolve(
                __dirname,
                "node_modules/jquery/dist/jquery.js",
            ),
        },
    },
    json: {
        stringify: true, // Helps with JSON import compatibility
    },
    build: {
        commonjsOptions: {
            include: [/node_modules/], // Helps with importing CommonJS modules
        },
    },
});
