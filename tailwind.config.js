/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            // colors: {
            //     "txt-yellow": "#FBD55B",
            //     "txt-maroon": "#2D0001",
            //     "txt-footer-maroon": "#830800",
            //     "main-color": "#830800",
            //     "bg-color": "#181818",
            // },
        },
    },
    plugins: [],
};
