import type { Config } from 'tailwindcss';

const config: Config = {
  content: [
    './src/pages/**/*.{js,ts,jsx,tsx,mdx}',
    './src/components/**/*.{js,ts,jsx,tsx,mdx}',
    './src/app/**/*.{js,ts,jsx,tsx,mdx}',
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#fbf7f4',
          100: '#f6ede6',
          200: '#eddcd0',
          300: '#dec0ab',
          400: '#ca9e7f',
          500: '#b8815b', // Main brand color (warm wood brown)
          600: '#a9704c',
          700: '#8d593b',
          800: '#714831',
          900: '#5c3b29',
          950: '#3c2419',
        },
        secondary: {
          50: '#f6f6f6',
          100: '#e7e7e7',
          200: '#d1d1d1',
          300: '#b0b0b0',
          400: '#888888',
          500: '#6d6d6d',
          600: '#5d5d5d',
          700: '#4f4f4f',
          800: '#454545',
          900: '#3d3d3d',
          950: '#1a1a1a', // Charcoal black for high-end text/dark sections
        },
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        serif: ['Outfit', 'serif'],
      },
    },
  },
  plugins: [],
};
export default config;
