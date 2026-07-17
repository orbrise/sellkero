import colors from 'tailwindcss/colors';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'primary': '#002f34',
        'teal': colors.teal,
        'cyan-olx': '#3a77ff',
        'orange': '#ff6b35',
        'coral': '#ffce32',
        'light': '#f2f4f5',
        'dark': '#002f34',
        'muted': '#7f9799',
      },
      fontFamily: {
        sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      boxShadow: {
        'card': '0 1px 4px rgba(0, 47, 52, 0.08)',
        'card-hover': '0 4px 16px rgba(0, 47, 52, 0.12)',
        'dropdown': '0 4px 20px rgba(0, 47, 52, 0.15)',
      },
    },
  },
  plugins: [],
}

