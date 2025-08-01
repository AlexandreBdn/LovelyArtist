module.exports = {
  presets: [
    [
      '@babel/preset-env',
      {
        useBuiltIns: 'usage',
        corejs: '3.38',
      },
    ],
    '@babel/preset-react'
  ],
  // important pour transpiler aussi GLightbox ou d'autres packages ES modules
  ignore: []
};
