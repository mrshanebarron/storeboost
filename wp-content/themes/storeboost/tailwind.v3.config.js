module.exports = {
  content: ['./**/*.php'],
  theme: {
    extend: {
      fontFamily: {
        sans: ['system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', '"Helvetica Neue"', 'Arial', 'sans-serif'],
      },
      colors: {
        shop: {
          bg: '#FFFFFF',
          surface: '#F8FAFC',
          card: '#FFFFFF',
          text: '#0F172A',
          muted: '#64748B',
          border: '#E2E8F0',
        },
        'shop-dark': {
          bg: '#0F172A',
          surface: '#1E293B',
          card: '#334155',
          text: '#F1F5F9',
          muted: '#94A3B8',
          border: '#475569',
        },
        accent: '#4F46E5',
        'accent-light': '#6366F1',
        sale: '#EF4444',
      },
    },
  },
  plugins: [],
}
