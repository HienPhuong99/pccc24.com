let mix = require('laravel-mix');
const path = require('path');
mix.js('src/js/app.js', 'js')
.react()
.postCss('src/css/app.css', 'css',[
    require("tailwindcss")
]).js('src/js/admin.js', 'js')
.react()
.postCss('src/css/admin.css', 'css')
.version()
.webpackConfig({
    resolve: {
      alias: {
        '@': path.resolve('src/js')
      }
    },
  })
.setPublicPath('public');