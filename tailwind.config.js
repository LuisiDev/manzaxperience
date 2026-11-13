/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./*.php", 
        "./src/**/*.{html,js,php}", 
        "./node_modules/flowbite/**/*.js"
    ],
    darkMode: "class",
    theme: {
      extend: {},
    },
    plugins: [
      require("flowbite/plugin")({
        charts: true,
        datatables: true,
      })
    ],
};