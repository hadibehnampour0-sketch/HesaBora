/** @type {import('tailwindcss').Config} */
export default {
  darkMode: ["selector", '[data-theme="dark"]'],
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./public/tour.html",
    "./public/video-tour.html",
    "./public/brochure.html",
    "./public/teaser.html",
    "./public/episode-*.html",
  ],
  theme: {
    extend: {},
  },
}
