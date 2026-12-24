const fs = require('node:fs');
const path = require('node:path');

const dir = path.join(__dirname, '../core/components/modxcomments/elements/chunks');
module.exports = Object.fromEntries(fs.readdirSync(dir)
  .filter(file => file.startsWith('frontend.') && file.endsWith('.tpl'))
  .map(file => [file.split('.')[1], fs.readFileSync(path.join(dir, file), 'utf8').trim()]));
