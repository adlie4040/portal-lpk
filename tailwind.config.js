module.exports = {
  darkMode: 'class', // <--- PENTING: gunakan 'class' supaya kita bisa toggle dark via .dark class
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
    './resources/css/**/*.css',
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}