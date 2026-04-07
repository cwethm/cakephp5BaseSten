// webpack.config.js
module.exports = {
  entry: {
    core: './src/js/DOMMutationBinder.js',
    modules: './src/js/modules/index.js'
  },
  output: {
    filename: 'js/[name].bundle.js',
    chunkFilename: 'js/modules/[name].chunk.js'
  },
  optimization: {
    splitChunks: {
      chunks: 'async',
      minSize: 20000
    }
  }
};