/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.{php,html,js}" // CORRECCIÓN: Se añadió 'php' a la lista para que escanee tus archivos.
  ], 
  theme: {
    extend: {
      colors: {
        'econo-black': '#111111',
        'econo-gray': '#f5f5f5',
        'econo-darkgray': '#333333',
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
      animation: {
        'fade-in': 'fadeIn 0.5s ease-in-out',
        'slide-up': 'slideUp 0.5s ease-out',
        'count-up': 'countUp 3s ease-out forwards',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { transform: 'translateY(20px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        },
        countUp: {
          '0%': { opacity: '0', content: '"0"' },
          '100%': { opacity: '1' },
        },
      },
    },
  },
  plugins: [],
}