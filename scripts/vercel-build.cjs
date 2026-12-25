const fs = require('node:fs');

fs.rmSync('dist', {
    recursive: true,
    force: true
});

fs.cpSync('public', 'dist', {
    recursive: true,
    filter: (src) => !/\.php$/i.test(src)
});

console.log('Static assets prepared successfully.');