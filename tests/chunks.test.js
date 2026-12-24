const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');
const templates = require('./frontend-templates');
const script = fs.readFileSync(path.join(__dirname, '../assets/components/modxcomments/js/comments.js'), 'utf8');

function widget(overrides = {}) {
  const context = {};
  vm.runInNewContext(script.replace('  function boot()', '  globalThis.Widget = ModxComments; return; function boot()'), context);
  const root = { dataset: { mcTemplates: JSON.stringify({ ...templates, ...overrides }) } };
  const instance = new context.Widget(root);
  instance.i18n = { reply: 'Ответить', guest: 'Гость', admin: 'Админ', comment_deleted: 'Удалён' };
  return instance;
}

const comment = {
  id: 1, author: { name: '<author>{{html.footer}}', isAdmin: true },
  content: '</textarea>{{t.reply}}', contentHtml: '<a href="/">safe link</a>{{t.reply}}',
  replyTo: { author: '<name>', excerpt: '<quote>' }, canReply: true, votes: { up: 3, mine: 1 }
};

test('custom chunks compose once and only explicit HTML fields are unescaped', () => {
  const w = widget({ comment: '<section>{{author}}{{html.header}}{{html.quote}}{{html.content}}{{html.footer}}</section>' });
  const html = w.renderComment(comment);
  assert.match(html, /^<section>&lt;author&gt;{{html.footer}}/);
  assert.match(html, /★ Админ/);
  assert.match(html, /&lt;name&gt;.*&lt;quote&gt;/);
  assert.match(html, /<a href="\/">safe link<\/a>{{t.reply}}/);
  assert.match(html, /mc-vote is-active/);
  assert.match(html, /Ответить/);
  assert.doesNotMatch(html, /data-mc-action="edit"|<author>|<quote>/);
  w.editingId = 1;
  assert.match(w.renderComment(comment), /&lt;\/textarea&gt;{{t.reply}}<\/textarea>/);
});

test('pending, deleted and confirmation states keep the correct controls', () => {
  const w = widget();
  const pending = w.renderComment({ ...comment, localPending: true, status: 'pending' });
  assert.match(pending, /mc-pending-note/);
  assert.doesNotMatch(pending, /data-mc-action/);
  const deleted = w.renderComment({ ...comment, deleted: true });
  assert.match(deleted, /Удалён/);
  assert.doesNotMatch(deleted, /safe link|mc-author|data-mc-action/);
  w.deletingId = 1;
  assert.match(w.renderComment(comment), /data-mc-action="confirm-delete"/);
});

test('guest form, pager and toolbar preserve hooks and translate safely', () => {
  const w = widget();
  w.i18n.write_comment = '"<test>';
  assert.match(w.template('form', { guest: true }), /name="author_email"/);
  assert.doesNotMatch(w.template('form', { guest: false }), /name="author_email"/);
  assert.match(w.template('form'), /placeholder="&quot;&lt;test&gt;"/);
  assert.match(w.template('toolbar'), /data-mc-link-toggle/);
  assert.match(w.template('pagination', { previous: 1, prevDisabled: 'disabled' }), /data-mc-page="1" disabled/);
  assert.equal(Object.keys(templates).length, 15);
});
