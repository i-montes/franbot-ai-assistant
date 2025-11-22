import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'path';

export default defineConfig({
    plugins: [react({ jsxRuntime: 'classic' })],
    build: {
        outDir: 'dist',
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: {
                main: path.resolve(__dirname, 'src/index.tsx'),
            },
            output: {
                entryFileNames: '[name].js',
                chunkFileNames: '[name].js',
                assetFileNames: '[name].[ext]',
                format: 'iife',
                globals: {
                    'react': 'wp.element',
                    'react-dom': 'wp.element',
                    'react/jsx-runtime': 'wp.element',
                    '@wordpress/plugins': 'wp.plugins',
                    '@wordpress/edit-post': 'wp.editPost',
                    '@wordpress/editor': 'wp.editor',
                    '@wordpress/element': 'wp.element',
                    '@wordpress/components': 'wp.components',
                    '@wordpress/data': 'wp.data',
                    '@wordpress/blocks': 'wp.blocks',
                    '@wordpress/api-fetch': 'wp.apiFetch',
                },
            },
            // Externalize React and WordPress globals so they are not bundled
            external: [
                'react',
                'react-dom',
                /@wordpress\/.*/,
            ],
        },
    },
});
