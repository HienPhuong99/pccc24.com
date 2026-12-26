/** @type {import('tailwindcss').Config} */
const defaultTheme = require('tailwindcss/defaultTheme')
module.exports = {
  content: [
    "./app/Views/**/**/*.php",
    "./app/Views/**/*.php",
    "./app/Views/*.php",
    "./src/**/*.js",
    "./src/**/*.jsx"
  ],
  theme: {
    screens: {
      'xs-s': '100px',
      'xs': '380px',
      'sm-m': '560px',
      'lg-g': '890px',
      ...defaultTheme.screens,
    },
  },
  plugins: [],
}

