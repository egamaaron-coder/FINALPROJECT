import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    plugins: [tailwindcss()],
    publicDir: false,
    build: {
        outDir: 'public/library-theme',
        rollupOptions: {
            input: 'resources/css/library.css',
            output: { assetFileNames: 'library.css' },
        },
    },
})
