/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./resources/views/**/*.blade.php', './app/**/*.php'],
  theme: {
    extend: {
      fontFamily: {
        sans: ['AppleGaramond', '"EB Garamond"', 'Georgia', 'serif'],
        serif: ['AppleGaramond', '"EB Garamond"', 'Georgia', 'serif'],
      },
    },
  },
  plugins: [],
};
