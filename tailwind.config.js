/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/css/tailadmin.css', // Important: Permet à v4 de détecter les classes @utility
    ],

    theme: {
        extend: {},
    },

    plugins: [],
};
