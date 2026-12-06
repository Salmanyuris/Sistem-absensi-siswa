/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./*.php", "./app/**/*.php"],
  theme: {
    extend: {
      fontFamily: {
        sans: ["Poppins", "Montserrat", "ui-sans-serif", "system-ui", "sans-serif"],
      },
    },
  },
  plugins: [],
};
