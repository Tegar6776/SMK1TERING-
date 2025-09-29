// vite.config.js

import laravel from "laravel-vite-plugin";
import { defineConfig } from "vite";

export default defineConfig({
	plugins: [
		laravel({
			input: ["resources/css/app.css", "resources/js/app.js"],
			refresh: true,
		}),
	],
	server: {
		watch: { ignored: ["**/vendor/**", "**/storage/**"] },
	},
	build: {
		sourcemap: false,
		minify: "esbuild",
		cssCodeSplit: true,
	},
	css: { devSourcemap: false },
});
