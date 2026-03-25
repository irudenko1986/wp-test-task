const path = require('path');

module.exports = {
  entry: './assets/src/js/main.js',

  output: {
    filename: 'bundle.js',
    path: path.resolve(__dirname, 'assets/dist'),
  },

  module: {
    rules: [
      {
        test: /\.scss$/,
        use: [
          'style-loader',
          'css-loader',
          'sass-loader'
        ]
      }
    ]
  },

  mode: 'development'
};