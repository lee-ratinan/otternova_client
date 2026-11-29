<?php
/**
 * Fills partials/announcement_line from admin/announcements: one small line per announcement, its message as text,
 * "Read more" when it has an https link, and a close button. A closed one is remembered by its public_id in this
 * browser's localStorage and not shown again; without localStorage it shows again on the next page.
 *
 * @var string $url admin/announcements
 */
$config = [
    'url'    => $url,
    'labels' => ['readMore' => lang('Announcement.read-more'), 'close' => lang('Announcement.close')],
];
?>
(function (cfg) {
  'use strict';
  var box = document.getElementById('announcement-line');
  if (!box || !window.fetch) { return; }
  var KEY = 'otternova.closedAnnouncements';

  function closed() {
    try {
      var list = JSON.parse(window.localStorage.getItem(KEY) || '[]');
      return Array.isArray(list) ? list : [];
    } catch (e) { return []; }
  }

  function remember(id) {
    try {
      var list = closed().filter(function (x) { return x !== id; });
      list.push(id);
      window.localStorage.setItem(KEY, JSON.stringify(list.slice(-50)));
    } catch (e) { /* not remembered: it shows again on the next page */ }
  }

  function line(item) {
    var row = document.createElement('div');
    row.className = 'alert alert-info alert-dismissible small py-1 px-3 mb-2 pe-5';
    row.setAttribute('role', 'status');
    row.appendChild(document.createTextNode(item.message));
    if (/^https:\/\//i.test(item.link_url || '')) {
      var link = document.createElement('a');
      link.className = 'alert-link ms-2';
      link.href = item.link_url;
      link.target = '_blank';
      link.rel = 'noopener';
      link.textContent = cfg.labels.readMore;
      row.appendChild(link);
    }
    var close = document.createElement('button');
    close.type = 'button';
    close.className = 'btn-close btn-sm py-2';
    close.setAttribute('aria-label', cfg.labels.close);
    close.addEventListener('click', function () {
      remember(item.public_id);
      row.remove();
    });
    row.appendChild(close);
    return row;
  }

  fetch(cfg.url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
    .then(function (response) { return response.ok ? response.json() : null; })
    .then(function (json) {
      var gone = closed();
      ((json && json.announcements) || []).forEach(function (item) {
        if (item.public_id && item.message && gone.indexOf(item.public_id) === -1) { box.appendChild(line(item)); }
      });
    })
    .catch(function () { /* no line this time */ });
})(<?= json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
