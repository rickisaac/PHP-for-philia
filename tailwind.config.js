/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./public/**/*.php",
    "./views/**/*.php",
    "./includes/**/*.php",
    "./public/assets/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        philia: {
          gold: '#D4AF37',
          black: '#0C0C0C',
          silver: '#C0C0C0',
          light: '#F5F5F5',
          burgundy: '#7A1F33',
          cream: '#F2E2C4'
        }
      },
      fontFamily: {
        sans: ['"Cinzel"', 'sans-serif'], // Or any premium font
        body: ['"Lato"', 'sans-serif']
      }
    },
  },
  plugins: [],
}
