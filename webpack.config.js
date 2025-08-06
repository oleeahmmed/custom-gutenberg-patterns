// custom-gutenberg-patterns/webpack.config.js
const path = require('path');

module.exports = {
    entry: './index.js', // একটি ডামি JS এন্ট্রি পয়েন্ট
    output: {
        path: path.resolve(__dirname, 'build'),
        filename: 'index.js', // একটি ন্যূনতম JS ফাইল তৈরি হবে
    },
    module: {
        rules: [
            {
                test: /\.js$/, // .js ফাইলগুলির জন্য নিয়ম
                exclude: /node_modules/, // node_modules ফোল্ডার বাদ দিন
                use: {
                    loader: 'babel-loader', // babel-loader ব্যবহার করুন
                },
            },
            // CSS নিয়মটি এখানে সরাসরি প্রয়োজন নেই কারণ postcss-cli এটি হ্যান্ডেল করবে,
            // তবে ভবিষ্যতের জন্য রাখা যেতে পারে।
            {
                test: /\.css$/i,
                use: ['style-loader', 'css-loader', 'postcss-loader'],
            },
        ],
    },
};