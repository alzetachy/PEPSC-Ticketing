/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
    ],

    theme: {
        extend: {
            colors: {
                primary: "#0E26FD",
                secondary: "#2670F5",
                accent: "#FFB003",
                background: "#DEF4FE",
            },

            boxShadow: {
                soft: "0 10px 30px rgba(14, 38, 253, 0.08)",
            },
        },
    },

    plugins: [],
};