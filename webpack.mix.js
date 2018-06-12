let mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix
//        .sass('resources/assets/sass/frontend/app.scss', 'public/css/frontend.css')
        .sass('resources/assets/sass/frontend/home.scss', 'public/css/home.css')
        .sass('resources/assets/sass/frontend/landing-page.scss', 'public/css/landing-page.css')
        .sass('resources/assets/sass/frontend/terms-conditions.scss', 'public/css/terms-conditions.css')
        .sass('resources/assets/sass/frontend/login.scss', 'public/css/login.css')
        .sass('resources/assets/sass/frontend/contact.scss', 'public/css/contact.css')
        .sass('resources/assets/sass/frontend/register.scss', 'public/css/register.css')

        .js([
           'resources/assets/js/frontend/app.js',
           'resources/assets/js/plugin/sweetalert/sweetalert.min.js',
           'resources/assets/js/plugin/owl-carousel/owl-carousel.min.js',
           'resources/assets/js/plugin/isotope/isotope.min.js',
           'resources/assets/js/plugin/jquery-carousel/mousewheel.js',
           'resources/assets/js/plugin/jquery-carousel/jquery-carousel.min.js',
           'resources/assets/js/plugins.js'
        ], 'public/js/frontend.js')

        .sass('resources/assets/sass/backend/app.scss', 'public/css/backend.css')

        .js([
           'resources/assets/js/backend/app.js',
           'resources/assets/js/backend/script.js',
           'resources/assets/js/plugin/sweetalert/sweetalert.min.js',
           'resources/assets/js/plugins.js'
        ], 'public/js/backend.js')

        .options({processCssUrls: false});
if (mix.inProduction) {
   mix.version();
}