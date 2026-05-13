/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class', // <--- Baris ajaib untuk mengaktifkan Mode Gelap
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