/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        // Calm tech color palette
        primary: {
          50: '#FAFAFA',  // Putih lembut (background utama)
          100: '#F5F5F5',
          200: '#EEEEEE',
          300: '#E0E0E0',
        },
        sage: {
          light: '#D4E8DD',
          DEFAULT: '#A8D5BA',  // Mint sage - menenangkan
          dark: '#7DBE9A',
        },
        peach: {
          light: '#FECBB5',
          DEFAULT: '#FDB095',  // Peach hangat
          dark: '#FC9675',
        },
        lavender: {
          light: '#F3F4FB',
          DEFAULT: '#E8EAF6',  // Lavender netral
          dark: '#C5CAE9',
        },
        neutral: {
          text: '#374151',      // Teks utama
          placeholder: '#9CA3AF', // Placeholder
        },
        status: {
          positive: '#4ADE80',  // Status positif
          warning: '#FDB095',   // Warning
          alert: '#E86E5A',     // Alert burnout
        },
        link: '#3B82F6',        // Tautan
      },
      fontFamily: {
        poppins: ['Poppins', 'sans-serif'],
        nunito: ['Nunito Sans', 'sans-serif'],
      },
      boxShadow: {
        'soft': '0 2px 8px rgba(0, 0, 0, 0.06)',
        'soft-lg': '0 4px 16px rgba(0, 0, 0, 0.08)',
      },
      animation: {
        'fade-in': 'fadeIn 0.5s ease-in',
        'slide-up': 'slideUp 0.4s ease-out',
        'breathe': 'breathe 4s ease-in-out infinite',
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
        breathe: {
          '0%, 100%': { transform: 'scale(1)', opacity: '0.7' },
          '50%': { transform: 'scale(1.1)', opacity: '1' },
        },
      },
    },
  },
  plugins: [],
}
