const path = require('path');
const HtmlWebpackPlugin = require('html-webpack-plugin');

module.exports = (env, argv) => {
  const isDevelopment = argv.mode === 'development';

  return {
    entry: './src/js/main.js',
    output: {
      filename: "main.js",
      path: path.resolve(__dirname, 'dist'),
      clean: true
    },

    plugins: [
      new HtmlWebpackPlugin({
        template: './src/index.html'
      })
    ],
    module: {
      rules: [
        {
          test: /\.scss$/,
          use: [{
            loader: 'style-loader'},
            {loader: 'css-loader'},
            {
              loader: 'postcss-loader',
              options: {
                postcssOptions: {
                  plugins: ['autoprefixer']
                }
              }
            },
            {
              loader: 'sass-loader',
              options: {
                sassOptions: {
                  quietDeps: true,
                  silenceDeprecations: ['import'],
                  style: 'compressed'
                }
              }
            }
          ]
        }
      ]
    },
    resolve: {
      alias: {
        'jquery': 'jquery/src/jquery'
      }
    },
    devServer: {
      static: './dist',
      port: 8080,
      open: true,
      hot: true,
      watchFiles: ['src/**/*']
    }
  };
};