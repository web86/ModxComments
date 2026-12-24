const assert = require('node:assert/strict');
const test = require('node:test');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

// Exercise the actual renderers without starting ExtJS or attaching a DOM.
const source = fs.readFileSync(path.join(__dirname, '../assets/components/modxcomments/mgr/js/mgr.js'), 'utf8');
function workspace(locale = 'en', fetch) {
  const lexicon = fs.readFileSync(path.join(__dirname, '../core/components/modxcomments/lexicon', locale, 'default.inc.php'), 'utf8');
  const context = {
    URL, URLSearchParams, fetch, location: { href: 'https://site.invalid/manager/' }, MODx: { config: { manager_url: '/manager/' } },
    _: key => {
      assert.ok(lexicon.includes("['" + key + "']"), 'Missing translation ' + key);
      return key;
    }
  };
  vm.runInNewContext(source.replace('  Ext.onReady(', '  globalThis.Workspace = Workspace; return; Ext.onReady('), context);
  return Object.assign(Object.create(context.Workspace.prototype), {
    locale, today: '2026-12-24', yesterday: '2026-12-23', focusId: 42, drafts: new Map()
  });
}

const sample = {
  id: 42, status: 'published', resource_id: 1, resource_url: '/resource?x=1&y=2', resource_title: 'Resource',
  author_name: 'Example', author_email: 'test@example.org', depth: 1, parent_id: 3,
  content: 'Comment', createdon: '2026-12-24 11:11:00', upvotes: 2, downvotes: 1
};
const limits = { maxDepth: 2, maxLength: 5000 };

for (const locale of ['ru', 'en']) {
  test(locale + ' manager escapes user text, attributes and drafts', () => {
    const ui = workspace(locale);
    const text = '"></textarea><img src=x onerror="x">';
    ui.drafts.set(42, text);
    const record = { ...sample, author_name: text, author_email: text, content: text, resource_title: text,
      parent_author: text, parent_excerpt: text, resource_url: 'javascript:void(0)' };
    const html = ui.row(record, false) + ui.bubble(record, limits);
    assert.doesNotMatch(html, /<img|javascript:|onerror="x"/);
    assert.match(html, /&lt;img/);
    assert.match(html, /modxcomments.today/);
    assert.match(ui.date('2026-12-23 01:20:59'), /modxcomments.yesterday.*01:20/);
  });

  test(locale + ' discussion only offers valid actions', () => {
    const ui = workspace(locale);
    const html = ui.bubble(sample, limits);
    assert.match(html, /data-act="reply"/);
    assert.match(html, /https:\/\/site\.invalid\/resource\?x=1&amp;y=2#comment-42/);
    assert.doesNotMatch(ui.bubble({ ...sample, depth: 2 }, limits), /data-act="reply"/);
    for (const status of ['pending', 'spam', 'deleted']) {
      const record = { ...sample, status };
      const detail = ui.bubble(record, limits);
      assert.doesNotMatch(detail, /data-act="reply"/);
      assert.match(detail, /data-act="hardremove"/);
      if (status === 'deleted') assert.doesNotMatch(detail, /data-act="published"|>Comment</);
      else assert.match(detail, /data-act="published"/);
      assert.match(ui.row(record), /mcm-/);
    }
    ui.rows = [{ ...sample, status: 'deleted' }];
    ui.selected = new Set([42]);
    assert.deepEqual([...ui.actions(null, false).matchAll(/data-act="(\w+)"/g)].map(m => m[1]), ['hardremove']);
  });
}

test('the editor keeps the current resource and does not link back to itself', () => {
  const ui = workspace();
  ui.resource = 17;
  const record = { ...sample, resource_id: 17 };
  assert.match(ui.header(), /modxcomments.comment</);
  assert.doesNotMatch(ui.row(record), /mcm-source/);
  assert.doesNotMatch(ui.bubble(record, limits), /resource\/update/);
  assert.match(ui.bubble(record, limits), /data-act="sendreply"/);
  assert.doesNotMatch(ui.bubble(record, limits), /<form|type="submit"/);
});

test('every request in a resource tab carries its own resource ID', async () => {
  const calls = [];
  const ui = workspace('en', async (url, request) => {
    calls.push(request.body.get('resource'));
    return { ok: true, json: async () => ({ success: true }) };
  });
  await ui.request('getlist');
  ui.resource = 17;
  for (const action of ['getlist', 'thread', 'reply', 'status', 'remove', 'hardremove']) {
    await ui.request(action, { resource: 1 });
  }
  assert.deepEqual(calls, [null, '17', '17', '17', '17', '17', '17']);
});
