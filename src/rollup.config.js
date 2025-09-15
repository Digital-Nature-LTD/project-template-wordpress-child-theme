export default [
    {
        input: 'js/frontend/frontend.js',
        output: {
            file: '../public/assets/js/frontend/thistheme-frontend.js',
            format: 'umd',
            name: 'thistheme-frontend',
            sourcemap: true
        },
        plugins: [],
        external: []
    },
    {
        input: 'js/editor/editor.js',
        output: {
            file: '../public/assets/js/editor/thistheme-editor.js',
            format: 'esm',
            name: 'thistheme-editor',
            sourcemap: true
        },
        plugins: [],
        external: []
    },
];