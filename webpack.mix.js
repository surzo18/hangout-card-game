const mix = require('laravel-mix');
const TerserPlugin = require('terser-webpack-plugin');
const path = require("path");

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .js('resources/js/app-admin.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css')
    .copyDirectory('resources/assets/imgs', 'public/assets/imgs')
    .copyDirectory('resources/assets/svgs', 'public/assets/imgs');

if (!mix.inProduction()) {
    mix.sourceMaps();
}

if (mix.inProduction()) {
    mix.version();
    mix.minify('public/js/app.js');
    mix.minify('public/css/app.css');
}

mix.webpackConfig({
    stats: {
        all: false,
        assets: true,
        warnings: true,
        errors: true,
        errorDetails: true,
        moduleTrace: true,
        performance: true,
    },
    optimization: {
        minimize: true,
        minimizer: [
            new TerserPlugin({
                parallel: false,
                terserOptions: {
                    format: {
                        comments: false,
                    },
                },
                extractComments: false,
            }),
        ],
    },
    module: {
        rules: [
            {
                test: /\.css$/,
                use: [
                    'style-loader',
                    'css-loader',
                    {
                        loader: 'postcss-loader',
                        options: {
                            postcssOptions: {
                                config: path.resolve(__dirname, 'postcss.config.js')
                            }
                        }
                    }
                ]
            }
        ]
    }
});
