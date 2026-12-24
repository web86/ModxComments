(function () {
  'use strict';

  const icons = {
    search: '<circle cx="10.5" cy="10.5" r="7.3"/><path d="m16 16 5 5"/>',
    close: '<path d="m6 6 12 12M6 18 18 6"/>',
    refresh: '<path d="M20 10a8 8 0 1 0-1 7M20 4v6h-6"/>',
    compact: '<path d="M4 5h16M4 10h16M4 15h16M4 20h16"/>',
    regular: '<path d="M4 5h16M4 12h16M4 19h16"/>',
    check: '<path d="m4 12 5 5L20 6"/>',
    menu: '<path stroke-width="3.5" d="M5 12h.01M12 12h.01M19 12h.01"/>',
    page: '<path d="M14 2H5v20h14V7zM14 2v6h5M9 12h6M9 16h5"/>',
    external: '<path d="M15 3h6v6M21 3 11 13M10 5H4v15h15v-6"/>',
    link: '<path d="m10 13 4-4M8 10l-3 3a4 4 0 0 0 6 6l3-3M16 14l3-3a4 4 0 0 0-6-6l-3 3"/>',
    reply: '<path d="M4 4v7a4 4 0 0 0 4 4h11m-5-5 5 5-5 5"/>',
    admin: '<path d="m12 2 8 3v7c0 5-6 9-8 10-2-1-8-5-8-10V5zM8.5 12l2 2 5-5"/>',
    spam: '<circle cx="12" cy="12" r="9"/><path d="m6 6 12 12"/>',
    pending: '<circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/>',
    remove: '<path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7"/>',
    hardremove: '<path d="M12 3 2 21h20L12 3zM12 9v5m0 3v.1"/>',
    prev: '<path d="m15 6-6 6 6 6"/>',
    next: '<path d="m9 6 6 6-6 6"/>',
    first: '<path d="m17 6-6 6 6 6M6 6v12"/>',
    last: '<path d="m7 6 6 6-6 6M18 6v12"/>',
    thread: '<path d="M4 4h16v13H9l-5 4zM8 9h8M8 12h5"/>',
    up: '<path d="M7 10H3v11h4zM7 10l5-8c2 0 3 2 2 5l-1 2h6q3 0 2 4l-2 8H7"/>',
    copy: '<rect x="8" y="8" width="12" height="13" rx="2"/><path d="M15 5V3H4v13h1"/>'
  };

  const esc = value => String(value == null ? '' : value).replace(/[&<>"']/g, c =>
    ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
  const t = key => esc(_(key ? 'modxcomments.' + key : 'modxcomments'));
  const icon = (key, size = 16) => `<svg aria-hidden="true" width="${size}" height="${size}" viewBox="0 0 24 24"
    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">${icons[key]}</svg>`;
  const button = (action, label, glyph, id = 0, style = '', text = false, disabled = false) =>
    `<button type="button" data-act="${action}" data-id="${+id}" class="mcm-btn ${style}" title="${t(label)}"
      aria-label="${t(label)}" ${disabled ? 'disabled' : ''}>${glyph ? icon(glyph) : ''}${text ? t(label) : ''}</button>`;

  const statuses = ['all', 'pending', 'published', 'spam', 'deleted'];
  const operations = {
    published: ['publish', 'check'], pending: ['mark_pending', 'pending'],
    spam: ['mark_spam', 'spam'], remove: ['delete', 'remove'], hardremove: ['hard_delete', 'hardremove']
  };

  function badge(status) {
    if (!statuses.includes(status)) return '';
    const key = ['published', 'deleted'].includes(status) ? status + '_one' : status;
    return `<span class="mcm-pill mcm-${status}">${t(key)}</span>`;
  }

  function person(r, expanded = false) {
    const name = r.author_name || '—';
    const initial = name.trim().split(/\s+/).slice(0, 2).map(s => Array.from(s)[0]).join('').toUpperCase();
    let seed = 0;
    for (const c of String(r.author_email || name).toLowerCase()) seed = (seed * 31 + c.charCodeAt(0)) | 0;
    const role = r.is_admin ? `<span class="mcm-role">${icon('admin', 13)} ${t('admin')}</span>` : '';
    const mail = r.author_email ? `<button type="button" data-act="email" data-id="${+r.id}" class="mcm-email"
      title="${t('copy_email')} · ${esc(r.author_email)}">${esc(r.author_email)}${expanded ? icon('copy', 13) : ''}</button>` : '';
    return `<div class="mcm-person"><span class="mcm-avatar mcm-c${Math.abs(seed) % 6}" aria-hidden="true">${esc(initial)}</span>
      <div class="mcm-who"><span class="mcm-name" title="${esc(name)}">${esc(name)}</span>${role}${mail}</div></div>`;
  }

  function commentUrl(r) {
    if (!r.resource_url) return '';
    try {
      const url = new URL(r.resource_url, location.href);
      if (!['http:', 'https:'].includes(url.protocol)) return '';
      url.hash = 'comment-' + Number(r.id);
      return url.href;
    } catch (_) { return ''; }
  }

  function resourceLinks(r, inEditor) {
    const url = ['published', 'deleted'].includes(r.status) ? commentUrl(r) : '';
    const edit = MODx.config.manager_url + '?a=resource/update&id=' + Number(r.resource_id);
    return `${url ? `<a href="${esc(url)}" target="_blank" rel="noopener">${icon('external')}${t('open_site')}</a>
      ${button('link', 'copy_link', 'link', r.id, '', true)}` : ''}
      ${inEditor ? '' : `<a href="${esc(edit)}" target="_blank" rel="noopener">${icon('page')}${t('edit_resource')}</a>`}`;
  }

  class Workspace {
    constructor(root, resource = 0) {
      this.resource = resource;
      this.root = root;
      this.get = name => root.querySelector('.mcm-' + name);
      for (const key of ['tabs','list','pages','thread','bulk','menu','dialog','toast']) this[key] = this.get(key);
      this.input = root.querySelector('input');
      this.storage = 'modxcomments:' + location.pathname + ':' + (MODx.config.user_id || '') + ':';
      this.status = resource ? 'all' : this.pref('status') || 'all';
      if (!statuses.includes(this.status)) this.status = 'all';
      this.limit = Number(this.pref('limit')) || 20;
      if (![10,20,50,100].includes(this.limit)) this.limit = 20;
      this.locale = _('modxcomments.date_locale') === 'ru' ? 'ru' : 'en';
      this.rows = [];
      this.discussion = [];
      this.selected = new Set();
      this.drafts = new Map();
      this.start = this.total = this.focusId = this.listRequest = this.threadRequest = 0;
      this.query = '';
      this.busy = false;
      this.init();
    }

    pref(name, value) {
      try {
        if (value !== undefined) localStorage.setItem(this.storage + name, value);
        return localStorage.getItem(this.storage + name);
      } catch (_) { return null; }
    }

    init() {
      const root = this.root;
      root.querySelector('h2').innerHTML = this.resource ? t('resource_comments') + ' #' + this.resource : t();
      if (this.resource) {
        // The resource editor owns a surrounding form. Keep this tab independent.
        this.input.setAttribute('form', 'mcm-detached');
        root.addEventListener('keydown', event => {
          if (event.key === 'Enter' && event.target === this.input) event.preventDefault();
        });
      }
      this.get('search').insertAdjacentHTML('afterbegin', icon('search', 18));
      this.input.placeholder = _('modxcomments.find');
      this.input.setAttribute('aria-keyshortcuts', '/');
      this.input.setAttribute('aria-label', this.input.placeholder);
      this.get('options').insertAdjacentHTML('beforeend', `<span class="mcm-density"></span>${button('refresh','refresh','refresh',0,'mcm-outline')}`);
      this.density(this.pref('compact') === '1');
      this.thread.setAttribute('aria-label', _('modxcomments.thread'));
      this.tabs.setAttribute('aria-label', _('modxcomments.status'));
      this.list.innerHTML = `<div class="mcm-zero">${t('loading')}</div>`;
      this.input.addEventListener('input', () => {
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.filter(this.status), 300);
      });
      root.addEventListener('click', event => this.click(event));
      root.addEventListener('change', event => this.change(event.target));
      root.addEventListener('input', event => {
        if (event.target.matches('textarea')) this.drafts.set(+event.target.dataset.id, event.target.value);
      });
      root.addEventListener('contextmenu', event => {
        const row = event.target.closest('[data-row]');
        if (!row || event.target.closest('a,input,textarea')) return;
        event.preventDefault();
        this.showMenu(+row.dataset.row, row.querySelector('[data-act="menu"]'));
      });
      document.addEventListener('pointerdown', event => {
        if (!this.menu.contains(event.target) && !event.target.closest('[data-act="menu"]')) this.hideMenu();
      });
      document.addEventListener('keydown', event => {
        if (this.dialog.open || !root.getClientRects().length) return;
        if (event.key === '/' && !event.ctrlKey && !event.metaKey && !event.altKey &&
            !event.target.closest('input,textarea,select,[contenteditable]') &&
            (event.target === document.body || root.contains(event.target)) && this.input.offsetWidth) {
          event.preventDefault();
          this.input.focus();
          this.input.select();
        }
        if (event.key === 'Escape') {
          if (!this.menu.hidden) { this.hideMenu(); this.anchor?.focus(); }
          else if (this.focusId) this.closeThread(true);
        }
      });
      this.list.addEventListener('scroll', () => this.hideMenu());
      const fit = () => {
        this.hideMenu();
        root.style.setProperty('--mcm-height', Math.max(380, window.innerHeight - root.getBoundingClientRect().top) + 'px');
      };
      this.fit = fit;
      window.addEventListener('resize', fit);
      if (window.ResizeObserver) new ResizeObserver(fit).observe(root.parentElement);
      fit();
      this.load();
    }

    density(compact) {
      this.root.classList.toggle('mcm-tight', compact);
      const target = compact ? 'regular' : 'compact';
      this.get('density').innerHTML = button('density', target, target, 0, 'mcm-outline');
    }

    async request(action, params = {}) {
      const url = MODx.config.assets_url + 'components/modxcomments/mgr-connector.php';
      if (this.resource) params.resource = this.resource;
      const response = await fetch(url, {
        method: 'POST', credentials: 'same-origin', cache: 'no-store',
        body: new URLSearchParams({ action: 'mgr/comment/' + action, HTTP_MODAUTH: MODx.siteId, ...params })
      });
      const result = await response.json();
      if (!response.ok || !result.success) throw new Error(result.message || 'failed');
      return action === 'getlist' ? result : result.object;
    }

    notify(message, error = false) {
      clearTimeout(this.noticeTimer);
      this.toast.classList.toggle('mcm-error', error);
      this.toast.innerHTML = icon(error ? 'hardremove' : 'check') + message;
      this.toast.hidden = false;
      this.noticeTimer = setTimeout(() => { this.toast.hidden = true; }, error ? 5500 : 2600);
    }

    failure(error) {
      const key = error.message === 'invalid_manager_token' ? 'access_denied' : error.message;
      const known = ['access_denied','comment_not_found','resource_not_found','parent_not_found','content_required',
        'content_too_long','comment_create_cancelled','rate_limit_exceeded','max_depth_reached','selection_changed'];
      this.notify(t(known.includes(key) ? key : 'failed'), true);
    }

    filter(status) {
      clearTimeout(this.timer);
      this.status = status;
      if (!this.resource) this.pref('status', status);
      this.query = this.input.value.trim();
      this.start = 0;
      this.closeThread();
      this.load();
    }

    async load(keepPosition = false, changed = []) {
      const request = ++this.listRequest;
      this.root.classList.add('mcm-loading');
      this.list.setAttribute('aria-busy', 'true');
      this.hideMenu();
      this.selected.clear();
      this.bulk.hidden = true;
      try {
        const data = await this.request('getlist', {
          status: this.status === 'all' ? '' : this.status, query: this.query, start: this.start, limit: this.limit
        });
        if (request !== this.listRequest) return;
        this.rows = data.results;
        this.total = +data.total;
        this.start = +data.start;
        this.today = data.today;
        this.yesterday = data.yesterday;
        this.tabs.innerHTML = statuses.map(key =>
          `<button type="button" data-act="filter" data-status="${key}" aria-pressed="${this.status === key}">
          ${t(key === 'deleted' ? 'deleted_tab' : key)}<span>${+data.counts[key]}</span></button>`).join('');
        const y = keepPosition ? this.list.scrollTop : 0;
        this.list.innerHTML = this.rows.length ? this.header() + this.rows.map(r => this.row(r, changed.includes(+r.id))).join('') : this.empty();
        this.list.scrollTop = y;
        this.pagination();
      } catch (error) {
        if (request !== this.listRequest) return;
        this.failure(error);
        this.list.innerHTML = `<div class="mcm-zero">${t('failed')}${button('refresh','retry','refresh',0,'mcm-outline',true)}</div>`;
        this.pages.innerHTML = '';
      } finally {
        if (request === this.listRequest) {
          this.root.classList.remove('mcm-loading');
          this.list.removeAttribute('aria-busy');
        }
      }
    }

    date(raw) {
      if (!raw) return '—';
      const [day, time] = raw.split(' ');
      const date = new Date(day + 'T12:00:00Z');
      if (!time || Number.isNaN(date.getTime())) return esc(raw);
      const label = day === this.today ? t('today') : day === this.yesterday ? t('yesterday') :
        date.toLocaleDateString(this.locale, { day: 'numeric', month: 'short', year: day.slice(0,4) !== this.today.slice(0,4) ? 'numeric' : undefined, timeZone: 'UTC' });
      return `<time title="${esc(raw)}">${label} <span>${esc(time.slice(0,5))}</span></time>`;
    }

    header() {
      return `<div class="mcm-grid mcm-labels">
        <input type="checkbox" data-select="page" aria-label="${t('select_page')}">
        <span>${t('author')}</span><span class="mcm-label-body">${t(this.resource ? 'comment' : 'message_resource')}</span>
        <span class="mcm-label-status">${t('status')}</span><span class="mcm-label-date">${t('createdon')}</span>
        <span class="mcm-label-actions">${t('actions')}</span></div>`;
    }

    row(r, changed) {
      const id = +r.id;
      const quote = +r.parent_id ? `<span class="mcm-quote" title="${esc(r.parent_excerpt)}">${icon('reply', 13)} ${t('reply_to')} ${esc(r.parent_author || '#' + Number(r.parent_id))}</span>` : '';
      const pending = r.status === 'pending';
      return `<div class="mcm-grid mcm-row${id === this.focusId ? ' mcm-active' : ''}${changed ? ' mcm-changed' : ''}" data-row="${id}">
        <input type="checkbox" data-select="${id}" aria-label="${t('select')} #${id}">
        ${person(r)}
        <button type="button" data-act="open" data-id="${id}" class="mcm-message" title="${t('open_thread')} #${id}">
          ${quote}<span class="mcm-copy">${this.resource ? `<small>#${id} · </small>` : ''}${r.status === 'deleted' ? t('deleted_one') : esc(r.content)}</span>
          ${this.resource ? '' : `<span class="mcm-source">${icon('page',13)}<span>${esc(r.resource_title)}</span><small>· #${id}</small></span>`}
        </button>
        ${badge(r.status)}
        <div class="mcm-date">${this.date(r.createdon)}</div>
        <div class="mcm-tools">
          ${pending ? button('published','publish','check',id,'mcm-approve') : ''}
          ${r.status === 'published' ? button('pending','mark_pending','pending',id,'mcm-review') : ''}
          ${pending ? button('spam','mark_spam','spam',id,'mcm-reject') : ''}
          ${button('menu','actions','menu',id)}</div>
      </div>`;
    }

    empty() {
      const key = this.query ? 'no_match' : this.status === 'pending' ? 'reviewed' : 'empty';
      return `<div class="mcm-zero">${icon(key === 'reviewed' ? 'check' : 'thread', 28)}${t(key)}
        ${this.query || this.status !== 'all' ? button('reset','reset_filters','',0,'mcm-outline',true) : ''}</div>`;
    }

    pagination() {
      const page = Math.floor(this.start / this.limit);
      const last = Math.max(0, Math.ceil(this.total / this.limit) - 1);
      this.pages.innerHTML = `<span>${this.total ? (this.start + 1) + '–' + (this.start + this.rows.length) : '0'} ${t('of')} ${this.total}</span>
        <label>${t('per_page')} <select>${[10,20,50,100].map(n => `<option ${this.limit === n ? 'selected' : ''}>${n}</option>`).join('')}</select></label>
        <div>${button('page','first','first',0,'',false,!page)}${button('page','prev','prev',page-1,'',false,!page)}
          <span>${page+1} / ${last+1}</span>
          ${button('page','next','next',page+1,'',false,page===last)}${button('page','last','last',last,'',false,page===last)}</div>`;
    }

    actions(record, inline) {
      const items = record ? [record] : this.rows.filter(r => this.selected.has(+r.id));
      return Object.entries(operations).map(([action,[label,glyph]]) => {
        if (action !== 'hardremove' && items.every(r => r.status === 'deleted' || r.status === action)) return '';
        if (inline && action === 'hardremove') return '';
        const style = action === 'published' ? 'mcm-primary' : action === 'hardremove' ? 'mcm-danger' : 'mcm-outline';
        return button(action,label,glyph,record ? record.id : 0,style,true);
      }).join('');
    }

    change(input) {
      if (input.matches('select')) {
        this.limit = Number(input.value);
        this.pref('limit', this.limit);
        this.start = 0;
        this.load();
      } else if (input.matches('[data-risk]')) {
        this.dialog.querySelector('[data-act="confirm"]').disabled = !input.checked;
      } else if (input.matches('[data-select]')) {
        if (input.dataset.select === 'page') {
          this.selected = new Set(input.checked ? this.rows.map(r => +r.id) : []);
        } else {
          const id = Number(input.dataset.select);
          if (input.checked) this.selected.add(id);
          else this.selected.delete(id);
        }
        this.selection();
      }
    }

    selection() {
      const count = this.selected.size;
      for (const input of this.list.querySelectorAll('[data-select]')) {
        if (input.dataset.select === 'page') {
          input.checked = count > 0 && count === this.rows.length;
          input.indeterminate = count > 0 && !input.checked;
        } else {
          input.checked = this.selected.has(+input.dataset.select);
          input.closest('[data-row]').classList.toggle('mcm-checked', input.checked);
        }
      }
      this.bulk.hidden = !count;
      this.bulk.innerHTML = count ? `<strong>${t('selected')} · ${count}</strong>${this.actions(null,false)}
        ${button('clear','clear_selection','close')}` : '';
    }

    hideMenu() { this.menu.hidden = true; }

    showMenu(id, anchor) {
      const r = this.rows.find(item => +item.id === id);
      if (!r) return;
      this.anchor = anchor;
      this.menu.innerHTML = button('open','open_thread','thread',id,'',true) + resourceLinks(r, this.resource) +
        '<hr>' + this.actions(r,false);
      this.menu.hidden = false;
      const rect = anchor.getBoundingClientRect();
      const left = Math.max(6, Math.min(window.innerWidth - this.menu.offsetWidth - 6, rect.right - this.menu.offsetWidth));
      const top = Math.max(6, Math.min(window.innerHeight - this.menu.offsetHeight - 6, rect.bottom + 4));
      Object.assign(this.menu.style, { left: left + 'px', top: top + 'px' });
      this.menu.querySelector('button').focus({preventScroll:true});
    }

    async copy(text) {
      try {
        if (!text) throw new Error();
        if (navigator.clipboard) await navigator.clipboard.writeText(text);
        else {
          const field = document.createElement('textarea');
          field.value = text;
          this.root.appendChild(field);
          field.select();
          const ok = document.execCommand('copy');
          field.remove();
          if (!ok) throw new Error();
        }
        this.notify(t('copied'));
      } catch (_) { this.notify(t('copy_failed'), true); }
    }

    closeThread(focus = false) {
      this.threadRequest++;
      const oldId = this.focusId;
      this.focusId = 0;
      this.discussion = [];
      this.root.classList.remove('mcm-split');
      this.thread.hidden = true;
      this.thread.innerHTML = '';
      this.list.querySelector('.mcm-active')?.classList.remove('mcm-active');
      if (focus) this.list.querySelector(`[data-row="${oldId}"] .mcm-message`)?.focus();
    }

    async showThread(id, page) {
      const request = ++this.threadRequest;
      this.focusId = id;
      this.root.classList.add('mcm-split');
      this.thread.hidden = false;
      this.thread.innerHTML = `<div class="mcm-zero">${t('loading')}</div>`;
      this.list.querySelectorAll('[data-row]').forEach(el => el.classList.toggle('mcm-active', +el.dataset.row === id));
      const row = this.list.querySelector(`[data-row="${id}"]`);
      if (row) row.scrollIntoView({block:'nearest'});
      try {
        const data = await this.request('thread', page == null ? {id} : {id,page});
        if (request !== this.threadRequest) return;
        this.discussion = data.results;
        const target = this.discussion.find(r => +r.id === id) || this.discussion[0];
        if (!target) throw new Error('comment_not_found');
        this.thread.innerHTML = `<div class="mcm-thread-head"><div>
          <small>${t('thread')} · ${+data.total}</small>
          <h3>${esc(target.resource_title)}</h3></div>${button('close','close','close')}</div>
          <div class="mcm-messages">${this.discussion.map(r => this.bubble(r,data)).join('')}</div>
          ${data.total > data.limit ? `<div class="mcm-thread-pages">
          ${button('threadpage','prev','prev',data.page-1,'',false,!data.page)}
          ${data.page + 1} / ${Math.ceil(data.total/data.limit)}
          ${button('threadpage','next','next',data.page+1,'',false,(data.page+1)*data.limit>=data.total)}</div>` : ''}`;
        this.thread.querySelector('[data-act="close"]').focus({preventScroll:true});
        const focused = this.thread.querySelector('.mcm-focus');
        if (focused) {
          const messages = focused.parentElement;
          messages.scrollTop = focused.getBoundingClientRect().top - messages.getBoundingClientRect().top - 14;
        }
      } catch (error) {
        if (request !== this.threadRequest) return;
        this.closeThread();
        this.failure(error);
      }
    }

    bubble(r, data) {
      const id = +r.id;
      const active = id === this.focusId;
      const canReply = r.status === 'published' && +r.depth < data.maxDepth;
      const reply = canReply ? `<div class="mcm-reply" data-id="${id}" hidden>
        <textarea form="mcm-detached" maxlength="${+data.maxLength}" rows="4" data-id="${id}" aria-label="${t('reply_text')}" placeholder="${t('reply_text')}">${esc(this.drafts.get(id))}</textarea>
        <div><button type="button" data-act="sendreply" class="mcm-btn mcm-primary">${t('reply_publish')}</button>
        ${button('cancelreply','cancel','',id,'',true)}</div></div>` : '';
      return `<article data-bubble="${id}" class="mcm-bubble${active?' mcm-focus':''}">
        <div class="mcm-topline">${person(r,true)}${badge(r.status)}</div>
        <div class="mcm-meta">#${id} · ${this.date(r.createdon)}
          ${r.editedon ? ' · ' + t('edited') + ' ' + this.date(r.editedon) : ''}</div>
        ${+r.parent_id ? `<div class="mcm-parent">${icon('reply',14)} ${t('reply_to')} ${esc(r.parent_author || '#' + Number(r.parent_id))}
          <span>${esc(r.parent_excerpt)}</span></div>` : ''}
        <div class="mcm-text">${r.status === 'deleted' ? t('deleted_one') : esc(r.content)}</div>
        <div class="mcm-votes"><span aria-label="${t('votes_up')}">${icon('up',14)} ${+r.upvotes}</span>
          <span aria-label="${t('votes_down')}">${icon('up',14)} ${+r.downvotes}</span>
          ${canReply ? button('reply','reply','reply',id,'',true) : r.status === 'published' ? t('reply_limit') : ''}
          ${active ? '' : button('open','actions','menu',id,'',true)}</div>
        ${reply}
        ${active ? `<div class="mcm-actions">${this.actions(r,true)}</div>
        <div class="mcm-links">${resourceLinks(r, this.resource)}
          ${button('hardremove','hard_delete','hardremove',id,'mcm-danger',true)}</div>` : ''}
      </article>`;
    }

    async reply(form) {
      const id = +form.dataset.id;
      const content = form.querySelector('textarea').value.trim();
      if (this.busy) return;
      if (!content) return this.notify(t('content_required'), true);
      this.busy = true;
      form.querySelector('[data-act="sendreply"]').disabled = true;
      try {
        const result = await this.request('reply',{id,content});
        this.drafts.delete(id);
        this.notify(t('reply_sent'));
        const focus = this.focusId;
        await this.load(true,[+result.id]);
        if (focus && focus === this.focusId) await this.showThread(+result.id);
      } catch (error) { this.failure(error); }
      finally {
        form.querySelector('[data-act="sendreply"]').disabled = false;
        this.busy = false;
      }
    }

    async prepare(action, id) {
      if (this.busy) return;
      const ids = id ? [id] : this.rows.filter(r => this.selected.has(+r.id) &&
        (action === 'hardremove' || (r.status !== 'deleted' && r.status !== action))).map(r => +r.id);
      if (!ids.length) return;
      const hard = action === 'hardremove';
      if (!hard && action !== 'remove' && id) return this.apply(action, ids);
      const [title] = operations[action];
      let token = '';
      let message = action === 'remove' ? t('soft_confirm') : t('confirm_bulk');
      if (hard) {
        this.busy = true;
        try {
          const preview = await this.request(action, {ids:ids.join(',')});
          token = preview.confirm;
          message = `${t('hard_confirm')}<strong>${t('affected')} · ${+preview.affected}</strong>
            <label><input type="checkbox" data-risk> ${t('acknowledge')}</label>`;
        } catch (error) { this.failure(error); return; }
        finally { this.busy = false; }
      }
      this.pending = {action,ids,token};
      this.dialog.innerHTML = `<h3 id="mcm-question">${t(title)} · ${id ? '#' + id : ids.length}</h3>
        <div>${message}</div><footer>${button('cancel','cancel','',0,'mcm-outline',true)}
        ${button('confirm',title,'',0,hard || action === 'remove' ? 'mcm-destructive':'mcm-primary',true,hard)}</footer>`;
      this.dialog.showModal();
    }

    async apply(action, ids, token = '') {
      if (this.busy) return;
      this.busy = true;
      this.root.setAttribute('aria-busy','true');
      const status = statuses.includes(action);
      try {
        const result = await this.request(status ? 'status' : action, {
          ids: ids.join(','), status: status ? action : '', confirm: token
        });
        this.notify(t('updated_count') + ' · ' + Number(result.changed ?? result.deleted));
        if (action === 'hardremove') this.closeThread();
        const focus = this.focusId;
        await this.load(true,ids);
        if (focus && focus === this.focusId) await this.showThread(focus);
      } catch (error) {
        this.failure(error);
        await this.load(true);
      } finally {
        this.busy = false;
        this.root.removeAttribute('aria-busy');
      }
    }

    click(event) {
      const b = event.target.closest('[data-act]');
      const row = event.target.closest('[data-row]');
      if (!b) {
        if (event.target.closest('a')) this.hideMenu();
        else if (row && !event.target.closest('input') && !window.getSelection()?.toString()) this.showThread(+row.dataset.row);
        return;
      }
      const action = b.dataset.act;
      const id = +b.dataset.id;
      if (action === 'menu' && b === this.anchor && !this.menu.hidden) return this.hideMenu();
      this.hideMenu();
      if (Object.prototype.hasOwnProperty.call(operations,action)) return this.prepare(action,id);
      switch (action) {
        case 'menu': return this.showMenu(id,b);
        case 'open': return this.showThread(id);
        case 'close': return this.closeThread(true);
        case 'threadpage': return this.showThread(this.focusId,id);
        case 'refresh':
          if (this.focusId) this.showThread(this.focusId);
          return this.load(true);
        case 'density': {
          const compact = !this.root.classList.contains('mcm-tight');
          this.pref('compact', compact ? '1' : '0');
          return this.density(compact);
        }
        case 'filter': return this.filter(b.dataset.status);
        case 'reset': this.input.value = ''; return this.filter('all');
        case 'page': this.start = id * this.limit; return this.load();
        case 'clear': this.selected.clear(); return this.selection();
        case 'email':
        case 'link': {
          const record = [...this.rows,...this.discussion].find(r => +r.id === id);
          if (record) this.copy(action === 'link' ? commentUrl(record) : record.author_email);
          return;
        }
        case 'sendreply': return this.reply(b.closest('.mcm-reply'));
        case 'reply':
        case 'cancelreply': {
          const form = b.closest('article').querySelector('.mcm-reply');
          form.hidden = action === 'cancelreply';
          if (!form.hidden) {
            form.querySelector('textarea').focus({preventScroll:true});
            form.scrollIntoView({block:'nearest'});
          }
          return;
        }
        case 'cancel': return this.dialog.close();
        case 'confirm': {
          const {action:op,ids,token} = this.pending;
          this.dialog.close();
          return this.apply(op,ids,token);
        }
      }
    }
  }

  Ext.onReady(function () {
    const config = window.ModxCommentsTab;
    if (!config) {
      const root = document.querySelector('#modxcomments-panel-home-div .mcm');
      if (root) new Workspace(root);
      return;
    }
    // The resource form and its Ext tabs are created by the Manager on ready.
    function addTab() {
      const tabs = Ext.getCmp('modx-resource-tabs');
      if (!tabs || Ext.getCmp('modxcomments-resource-tab')) return;
      let workspace;
      const panel = tabs.add({
        id: 'modxcomments-resource-tab', title: _('modxcomments'), autoHeight: true,
        border: false, hideMode: 'display', html: config.html,
        listeners: {
          activate: function () {
            const root = document.querySelector('#modxcomments-panel-home-div .mcm');
            if (!root) return;
            if (!workspace) workspace = new Workspace(root, Number(config.resource));
            workspace.fit();
          },
          deactivate: function () { if (workspace) workspace.hideMenu(); }
        }
      });
      tabs.doLayout();
      if (MODx.request.tab === panel.id) tabs.setActiveTab(panel);
    }
    setTimeout(addTab, 0);
  });
})();
