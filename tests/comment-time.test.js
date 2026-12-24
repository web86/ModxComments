const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

const script = fs.readFileSync(path.join(__dirname, '../assets/components/modxcomments/js/comments.js'), 'utf8');
const now = Date.parse('2026-12-19T11:35:50Z');
const day = 86400;
process.env.TZ = 'Europe/Moscow';

// Run the public widget with stubbed web/init and web/comment/getlist responses.
async function render(locale, ages, intl = Intl) {
  const comments = ages.map((age, id) => ({
    id: id + 1, author: { name: 'Guest' }, contentHtml: 'Hello',
    createdTs: age === null ? 0 : now / 1000 - age, created: '<unknown>'
  }));
  const list = { addEventListener() {} };
  const root = {
    dataset: { api: '/ajax', mcTemplates: JSON.stringify(require('./frontend-templates')) }, classList: { toggle() {} },
    querySelector: selector => selector === '[data-mc-list]' ? list : { addEventListener() {} }
  };
  vm.runInNewContext(script, {
    document: { querySelectorAll: () => [root] },
    window: { Intl: intl, location: { href: 'https://example.invalid/' } },
    Date: class extends Date { static now() { return now; } },
    Intl: intl, URL,
    fetch: async url => ({
      json: async () => ({
        success: true,
        object: new URL(url).searchParams.get('action') === 'web/init'
          ? { settings: { locale, allowGuests: false }, user: { authenticated: false } }
          : { comments }
      })
    })
  });
  await new Promise(resolve => setImmediate(resolve));
  return list.innerHTML;
}

test('relative time stops at seven complete days', async () => {
  const html = await render('ru_RU', [300, 3599, 7 * day - 1, 7 * day, 80 * day]);
  const times = [...html.matchAll(/<time datetime="([^"]+)" title="([^"]+)">([^<]+)<\/time>/g)];
  assert.deepEqual(times.slice(0, 3).map(match => match[3]), ['5 минут назад', '59 минут назад', '6 дней назад']);
  assert.match(times[0][2], /19 декабря 2026.*14:30/);
  assert.match(times[3][3], /12 декабря 2026.*14:35/);
  assert.match(times[4][3], /30 сентября 2026.*14:35/);
  assert.equal(times[4][1], '2026-09-30T11:35:50.000Z');
  assert.equal(times[4][2], times[4][3]);
});

test('missing relative formatter and invalid timestamps degrade safely', async () => {
  const html = await render('en-US', [300, null], { DateTimeFormat: Intl.DateTimeFormat });
  assert.match(html, />December 19, 2026.*02:30.*PM<\/time>/);
  assert.match(html, /&lt;unknown&gt;/);
  assert.doesNotMatch(html, /1970|<unknown>/);
});
