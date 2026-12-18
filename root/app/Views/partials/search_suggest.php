<?php
/**
 * The dropdown of the header's search box (#any-search, and #any-search-mobile on small screens) in _layout_admin:
 * from 2 characters, 250 ms after typing stops, the matches of admin/search/suggest grouped by type; before that,
 * the client's recent searches (this browser's localStorage, per business). ↑ ↓ move, Enter opens the one picked,
 * or the one record the query names exactly, or else the full results page (the form's own submit); Esc closes.
 * / or Ctrl K (⌘K) focuses the box from anywhere on the page. See App\Controllers\Search.
 */
$config = [
    'url'      => base_url('admin/search/suggest'),
    'page'     => base_url('admin/search'),
    'min'      => \App\Controllers\Search::MIN_LENGTH,
    'storeKey' => 'otternova.search.recent.' . (string) currentBusinessSlug(),
    'text'     => [
        'recent'     => lang('Search.suggest.recent'),
        'clear'      => lang('Search.suggest.clear'),
        'type-more'  => lang('Search.suggest.type-more', [\App\Controllers\Search::MIN_LENGTH]),
        'searching'  => lang('Search.suggest.searching'),
        'none'       => lang('Search.suggest.none'),
        'none-hint'  => lang('Search.suggest.none-hint'),
        'failed'     => lang('Search.suggest.failed'),
        'type-failed'=> lang('Search.suggest.type-failed'),
        'see-all'    => lang('Search.suggest.see-all'),
        'all'        => lang('Search.suggest.all'),
        'go-to'      => lang('Search.suggest.go-to'),
        'keys'       => lang('Search.suggest.keys'),
    ],
];
?>
<style>
    .search-form.has-suggest { position: relative; }
    .search-suggest { position: absolute; top: calc(100% + 6px); left: 0; z-index: 1060; width: min(640px, calc(100vw - 24px));
        max-height: min(70vh, 640px); display: flex; flex-direction: column; background: var(--bs-body-bg); color: var(--bs-body-color);
        border: 1px solid var(--bs-border-color); border-radius: 12px; box-shadow: 0 18px 48px rgba(0, 0, 0, .16); overflow: hidden; text-align: start; }
    .search-suggest[hidden] { display: none; }
    .search-suggest-body { flex: 1 1 auto; min-height: 0; overflow-y: auto; padding: 6px; }
    .search-suggest-head { display: flex; justify-content: space-between; align-items: baseline; padding: 8px 10px 4px; font-size: .75rem;
        font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: var(--bs-secondary-color); }
    .search-suggest-head a, .search-suggest-head button { text-transform: none; letter-spacing: 0; font-size: .75rem; }
    .search-suggest-item { display: flex; align-items: center; gap: 10px; min-height: 44px; padding: 6px 10px; border-radius: 8px;
        color: inherit; text-decoration: none; }
    .search-suggest-item:hover, .search-suggest-item.active { background: var(--bs-tertiary-bg); color: inherit; }
    .search-suggest-item.exact { background: var(--bs-primary-bg-subtle); margin-bottom: 4px; }
    .search-suggest-text { flex: 1 1 auto; min-width: 0; }
    .search-suggest-text span { display: block; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .search-suggest-title { font-weight: 600; font-size: .9rem; }
    .search-suggest-sub { font-size: .78rem; color: var(--bs-secondary-color); }
    .search-suggest-meta { flex: none; font-size: .8rem; font-weight: 600; }
    .search-suggest-note { padding: 14px 12px; font-size: .85rem; color: var(--bs-secondary-color); }
    .search-suggest-foot { flex: none; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 6px 12px;
        padding: 8px 14px; border-top: 1px solid var(--bs-border-color); background: var(--bs-tertiary-bg); font-size: .75rem;
        color: var(--bs-secondary-color); }
    .search-suggest mark { padding: 0; }
</style>
<script>
(function (cfg) {
  'use strict';
  var forms = [];
  var timer = null;
  var controller = null;
  var seq = 0;

  function el(tag, className, text) {
    var node = document.createElement(tag);
    if (className) { node.className = className; }
    if (text !== undefined && text !== null) { node.textContent = text; }
    return node;
  }

  // the text, with every match of the query in a <mark>; built as nodes, so nothing in it is read as HTML
  function marked(text, query) {
    var span = el('span');
    text = String(text || '');
    var lower = text.toLowerCase();
    var needle = String(query || '').toLowerCase();
    var at = 0;
    var found;
    while (needle && (found = lower.indexOf(needle, at)) !== -1) {
      span.appendChild(document.createTextNode(text.slice(at, found)));
      span.appendChild(el('mark', null, text.slice(found, found + needle.length)));
      at = found + needle.length;
    }
    span.appendChild(document.createTextNode(text.slice(at)));
    return span;
  }

  function recent() {
    try { return JSON.parse(localStorage.getItem(cfg.storeKey) || '[]').filter(function (q) { return typeof q === 'string'; }).slice(0, 5); }
    catch (e) { return []; }
  }

  function remember(query) {
    query = String(query || '').trim();
    if (query.length < cfg.min) { return; }
    try {
      var list = recent().filter(function (q) { return q.toLowerCase() !== query.toLowerCase(); });
      list.unshift(query);
      localStorage.setItem(cfg.storeKey, JSON.stringify(list.slice(0, 5)));
    } catch (e) { /* private mode: no recent searches */ }
  }

  function Box(form, input) {
    var self = this;
    this.form = form;
    this.input = input;
    this.exact = null;
    this.active = -1;
    this.panel = el('div', 'search-suggest');
    this.panel.id = input.id + '-suggest';
    this.panel.hidden = true;
    this.body = el('div', 'search-suggest-body');
    this.body.setAttribute('role', 'listbox');
    this.body.id = input.id + '-listbox';
    this.foot = el('div', 'search-suggest-foot');
    this.panel.appendChild(this.body);
    this.panel.appendChild(this.foot);
    form.classList.add('has-suggest');
    form.appendChild(this.panel);
    input.setAttribute('role', 'combobox');
    input.setAttribute('aria-autocomplete', 'list');
    input.setAttribute('aria-expanded', 'false');
    input.setAttribute('aria-controls', this.body.id);

    input.addEventListener('focus', function () { self.update(true); });
    input.addEventListener('input', function () { self.update(false); });
    input.addEventListener('keydown', function (e) { self.key(e); });
    form.addEventListener('submit', function () { remember(input.value); });
    this.panel.addEventListener('mousedown', function (e) { e.preventDefault(); }); // keeps the focus in the box
    this.panel.addEventListener('click', function (e) {
      var link = e.target.closest('a[href]');
      if (link) { remember(input.value); }
    });
  }

  Box.prototype.open = function () {
    this.panel.hidden = false;
    this.input.setAttribute('aria-expanded', 'true');
  };

  Box.prototype.close = function () {
    this.panel.hidden = true;
    this.input.setAttribute('aria-expanded', 'false');
    this.input.removeAttribute('aria-activedescendant');
    this.active = -1;
  };

  Box.prototype.options = function () {
    return Array.prototype.slice.call(this.body.querySelectorAll('[role="option"]'));
  };

  Box.prototype.highlight = function (index) {
    var options = this.options();
    if (!options.length) { return; }
    this.active = (index + options.length) % options.length;
    options.forEach(function (option, i) { option.classList.toggle('active', i === this.active); option.setAttribute('aria-selected', i === this.active ? 'true' : 'false'); }, this);
    this.input.setAttribute('aria-activedescendant', options[this.active].id);
    options[this.active].scrollIntoView({ block: 'nearest' });
  };

  Box.prototype.key = function (e) {
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      if (this.panel.hidden) { this.update(true); return; }
      e.preventDefault();
      this.highlight(this.active + (e.key === 'ArrowDown' ? 1 : -1));
    } else if (e.key === 'Enter') {
      var options = this.options();
      var target = this.active >= 0 && options[this.active] ? options[this.active].href : (this.exact ? this.exact.url : null);
      if (target) {
        e.preventDefault();
        remember(this.input.value);
        window.location.href = target;
      } // otherwise the form goes to the full results page
    } else if (e.key === 'Escape') {
      if (!this.panel.hidden) { e.preventDefault(); this.close(); } else { this.input.blur(); }
    }
  };

  Box.prototype.option = function (href, title, sub, meta, badge, query, extraClass) {
    var link = el('a', 'search-suggest-item' + (extraClass ? ' ' + extraClass : ''));
    link.href = href;
    link.id = this.input.id + '-option-' + this.body.querySelectorAll('[role="option"]').length;
    link.setAttribute('role', 'option');
    link.setAttribute('aria-selected', 'false');
    var text = el('span', 'search-suggest-text');
    var t = marked(title, query); t.className = 'search-suggest-title'; text.appendChild(t);
    if (sub) { var s = marked(sub, query); s.className = 'search-suggest-sub'; text.appendChild(s); }
    link.appendChild(text);
    if (meta) { link.appendChild(el('span', 'search-suggest-meta', meta)); }
    if (badge && badge.text) { link.appendChild(el('span', 'badge ' + (badge.className || 'bg-secondary'), badge.text)); }
    return link;
  };

  Box.prototype.footer = function (allUrl, total) {
    this.foot.textContent = '';
    this.foot.appendChild(el('span', null, cfg.text.keys));
    if (allUrl) {
      var all = el('a', 'fw-semibold text-decoration-none', cfg.text.all.replace('{0}', total));
      all.href = allUrl;
      this.foot.appendChild(all);
    }
  };

  Box.prototype.showRecent = function () {
    var self = this;
    var list = recent();
    this.body.textContent = '';
    this.exact = null;
    this.active = -1;
    if (list.length) {
      var head = el('div', 'search-suggest-head');
      head.appendChild(el('span', null, cfg.text.recent));
      var clear = el('button', 'btn btn-link p-0', cfg.text.clear);
      clear.type = 'button';
      clear.addEventListener('click', function () {
        try { localStorage.removeItem(cfg.storeKey); } catch (e) { /* nothing kept */ }
        self.showRecent();
      });
      head.appendChild(clear);
      this.body.appendChild(head);
      list.forEach(function (query) {
        self.body.appendChild(self.option(cfg.page + '?q=' + encodeURIComponent(query), query, '', '', null, ''));
      });
    }
    this.body.appendChild(el('div', 'search-suggest-note', cfg.text['type-more']));
    this.footer(null, 0);
    this.open();
  };

  Box.prototype.update = function (focusOnly) {
    var self = this;
    var query = this.input.value.trim();
    clearTimeout(timer);
    if (query.length < cfg.min) {
      if (controller) { controller.abort(); }
      this.showRecent();
      return;
    }
    if (focusOnly && this.lastQuery === query && this.body.childNodes.length) { this.open(); return; }
    timer = setTimeout(function () { self.fetch(query); }, 250);
  };

  Box.prototype.fetch = function (query) {
    var self = this;
    var mine = ++seq;
    if (controller) { controller.abort(); }
    controller = window.AbortController ? new AbortController() : null;
    // keep the last results on screen; say it is searching only if the answer is slow
    var slow = setTimeout(function () {
      if (mine === seq && !self.body.childNodes.length) {
        self.body.appendChild(el('div', 'search-suggest-note', cfg.text.searching));
        self.open();
      }
    }, 300);
    fetch(cfg.url + '?q=' + encodeURIComponent(query), {
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin',
      signal: controller ? controller.signal : undefined
    })
      .then(function (response) {
        if (!response.ok) { throw new Error('HTTP ' + response.status); }
        return response.json();
      })
      .then(function (json) {
        clearTimeout(slow);
        if (mine !== seq) { return; } // a newer search has been sent
        self.lastQuery = query;
        self.render(json, query);
      })
      .catch(function (error) {
        clearTimeout(slow);
        if (mine !== seq || (error && error.name === 'AbortError')) { return; }
        self.body.textContent = '';
        self.exact = null;
        self.body.appendChild(el('div', 'search-suggest-note text-danger', cfg.text.failed));
        self.footer(cfg.page + '?q=' + encodeURIComponent(query), '');
        self.open();
      });
  };

  Box.prototype.render = function (json, query) {
    var self = this;
    var term = String(json.query || query);
    this.body.textContent = '';
    this.active = -1;
    this.input.removeAttribute('aria-activedescendant');
    this.exact = json.exact || null;
    if (this.exact) {
      this.body.appendChild(this.option(this.exact.url, cfg.text['go-to'].replace('{0}', this.exact.title), '', '↵', null, '', 'exact'));
    }
    (json.groups || []).forEach(function (group) {
      var head = el('div', 'search-suggest-head');
      head.appendChild(el('span', null, group.label));
      if (group.total > group.items.length) {
        var all = el('a', 'fw-semibold text-decoration-none', cfg.text['see-all'].replace('{0}', group.total));
        all.href = group.url;
        head.appendChild(all);
      }
      self.body.appendChild(head);
      if (group.failed) {
        self.body.appendChild(el('div', 'search-suggest-note text-danger', cfg.text['type-failed']));
      }
      group.items.forEach(function (item) {
        self.body.appendChild(self.option(item.url, item.title, item.subtitle, item.meta, { text: item.status, className: item.status_class }, term));
      });
    });
    if (!(json.groups || []).length) {
      var none = el('div', 'search-suggest-note');
      none.appendChild(el('div', 'fw-semibold text-body', cfg.text.none.replace('{0}', term)));
      none.appendChild(el('div', null, cfg.text['none-hint']));
      this.body.appendChild(none);
    }
    this.footer(json.all_url, json.total);
    this.open();
  };

  document.querySelectorAll('#any-search, #any-search-mobile').forEach(function (input) {
    if (input.form) { forms.push(new Box(input.form, input)); }
  });
  if (!forms.length) { return; }

  document.addEventListener('mousedown', function (e) {
    forms.forEach(function (box) { if (!box.form.contains(e.target)) { box.close(); } });
  });

  // / or Ctrl K (⌘K) from anywhere: the box that is on screen, or the mobile one opened
  document.addEventListener('keydown', function (e) {
    var target = e.target;
    var typing = target && (target.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(target.tagName));
    var shortcut = (e.key === 'k' || e.key === 'K') && (e.ctrlKey || e.metaKey) && !e.altKey && !e.shiftKey;
    if (!shortcut && (e.key !== '/' || typing || e.ctrlKey || e.metaKey || e.altKey)) { return; }
    var shown = forms.filter(function (box) { return box.input.offsetParent !== null; })[0];
    e.preventDefault();
    if (shown) { shown.input.focus(); shown.input.select(); return; }
    var toggle = document.querySelector('.search-toggle');
    if (toggle) { toggle.click(); }
    var mobile = document.getElementById('any-search-mobile');
    if (mobile) { setTimeout(function () { mobile.focus(); }, 50); }
  });
})(<?= json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>);
</script>
