/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class', // Kích hoạt Dark Mode qua class 'dark' ở thẻ html
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {},
    },
    plugins: [],
}
