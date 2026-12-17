<?php
/**
 * The script of promotion/index.php. It shows the business's announcement (or an empty form for a new one), saves the
 * times, link and lines with one button, uploads and removes each language's image on its own once it is saved, and
 * starts a new one in its place (the API deletes the old one, after the viewer confirms) or deletes it.
 * - the API keeps the times in UTC; the inputs show and take them in the viewer's local time, sent as "...Z"
 * - errors come back by the API's field names: starts_at, ends_at, link_url, lines.<code>, replace
 *
 * @var array $data v1/client/promotion: promotion (or null), options
 * @var array $urls Promotion::index() urls
 */
$config = [
    'data'     => $data,
    'urls'     => $urls,
    'csrf'     => ['header' => csrf_header(), 'hash' => csrf_hash()],
    'messages' => [
        'scheduled'     => lang('Promotion.state.scheduled'),
        'live'          => lang('Promotion.state.live'),
        'none'          => lang('Promotion.state.none'),
        'draft'         => lang('Promotion.state.new'),
        'default'       => lang('Promotion.line.default'),
        'linePlace'     => lang('Promotion.line.placeholder'),
        'noImage'       => lang('Promotion.image.none'),
        'choose'        => lang('Promotion.image.choose'),
        'upload'        => lang('Promotion.image.upload'),
        'remove'        => lang('Promotion.image.remove'),
        'imageFailed'   => lang('Promotion.image.failed'),
        'imageFallback' => lang('Promotion.image.fallback'),
        'save'          => lang('Promotion.save'),
        'start'         => lang('Promotion.start'),
        'saving'        => lang('Promotion.saving'),
        'saveFailed'    => lang('Promotion.save-failed'),
        'replaceAsk'    => lang('Promotion.replace-ask'),
        'deleteAsk'     => lang('Promotion.delete-ask'),
        'deleted'       => lang('Promotion.deleted'),
        'yes'           => lang('Promotion.confirm-yes'),
        'no'            => lang('Promotion.confirm-no'),
        'previewEmpty'  => lang('Promotion.preview.no-line'),
    ],
];
?>
(function (cfg) {
  'use strict';

  var M = cfg.messages;
  var page = document.getElementById('promotion-page');
  var options = cfg.data.options || {};
  var languages = options.languages || [];
  var allowed = !!options.allowed;
  var promotion = cfg.data.promotion || null;
  var creating = !promotion; // the form is for a new one (in place of the one there is, when there is)
  var csrfHash = cfg.csrf.hash;

  var startsInput = document.getElementById('promotion-starts');
  var endsInput = document.getElementById('promotion-ends');
  var linkInput = document.getElementById('promotion-link');
  var linesBox = document.getElementById('promotion-lines');
  var imagesBox = document.getElementById('promotion-images');
  var saveButton = document.getElementById('promotion-save');
  var newButton = document.getElementById('promotion-new');
  var deleteButton = document.getElementById('promotion-delete');
  var previewLanguage = document.getElementById('promotion-preview-language');

  // ---------------------------------------------------------------- helpers

  /** An element with attributes ("text" sets textContent, "on*" listeners) and children; text is never parsed as HTML */
  function el(tag, attrs, children) {
    var node = document.createElement(tag);
    Object.keys(attrs || {}).forEach(function (key) {
      var value = attrs[key];
      if (value === null || value === undefined || value === false) { return; }
      if (key === 'text') { node.textContent = value; }
      else if (key.indexOf('on') === 0) { node.addEventListener(key.slice(2), value); }
      else { node.setAttribute(key, value === true ? '' : value); }
    });
    (children || []).forEach(function (child) { if (child) { node.appendChild(typeof child === 'string' ? document.createTextNode(child) : child); } });
    return node;
  }

  function notify(type, text) {
    if (!text) { return; }
    if (window.toastr) { window.toastr[type](text); } else if (type === 'error') { window.alert(text); }
  }

  function confirmAsk(text) {
    if (window.Swal) {
      return window.Swal.fire({ text: text, icon: 'warning', showCancelButton: true, confirmButtonText: M.yes, cancelButtonText: M.no })
        .then(function (r) { return !!r.isConfirmed; });
    }
    return Promise.resolve(window.confirm(text));
  }

  /** POST JSON (or a FormData, sent as multipart) and resolve with { ok, json } */
  function post(url, body) {
    var headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    headers[cfg.csrf.header] = csrfHash;
    var isForm = body instanceof FormData;
    if (!isForm) { headers['Content-Type'] = 'application/json'; }
    return fetch(url, { method: 'POST', headers: headers, credentials: 'same-origin', body: isForm ? body : JSON.stringify(body || {}) })
      .then(function (response) {
        return response.json().catch(function () { return {}; }).then(function (json) {
          if (json.csrf_hash) { csrfHash = json.csrf_hash; }
          return { ok: response.ok && !!json.success, json: json };
        });
      })
      .catch(function () { return { ok: false, json: {} }; });
  }

  function pad(n) { return (n < 10 ? '0' : '') + n; }

  /** "2026-12-01 02:00:00" (UTC) as a datetime-local value in the viewer's time */
  function toLocalInput(utc) {
    if (!utc) { return ''; }
    var d = new Date(String(utc).replace(' ', 'T') + 'Z');
    if (isNaN(d.getTime())) { return ''; }
    return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
  }

  /** A datetime-local value (the viewer's time) as "2026-12-01T02:00:00Z"; '' when empty or not a time */
  function toUtc(local) {
    if (!local) { return ''; }
    var d = new Date(local);
    return isNaN(d.getTime()) ? '' : d.toISOString().slice(0, 19) + 'Z';
  }

  function languageOf(code) {
    for (var i = 0; i < languages.length; i++) { if (languages[i].code === code) { return languages[i]; } }
    return { code: code, name: code };
  }

  // ---------------------------------------------------------------- errors

  function clearErrors() {
    Array.prototype.forEach.call(page.querySelectorAll('[data-error-for]'), function (node) { node.textContent = ''; });
    Array.prototype.forEach.call(page.querySelectorAll('.is-invalid'), function (node) { node.classList.remove('is-invalid'); });
  }

  function showErrors(errors) {
    clearErrors();
    Object.keys(errors || {}).forEach(function (key) {
      var target = page.querySelector('[data-error-for="' + key + '"]');
      if (target) { target.textContent = errors[key]; }
      var input = page.querySelector('[data-input-for="' + key + '"]');
      if (input) { input.classList.add('is-invalid'); }
    });
    var first = page.querySelector('[data-error-for]:not(:empty)');
    if (first) { first.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
  }

  // ---------------------------------------------------------------- drawing

  function drawState() {
    var badge = document.getElementById('promotion-state');
    var state = creating ? (promotion ? 'draft' : 'none') : (promotion.state === 'L' ? 'live' : 'scheduled');
    badge.className = 'badge ' + ({ live: 'bg-success', scheduled: 'bg-info text-dark', draft: 'bg-warning text-dark', none: 'bg-secondary' })[state];
    badge.textContent = M[state];
    saveButton.querySelector('span').textContent = creating ? M.start : M.save;
    newButton.hidden = creating || !promotion;
    deleteButton.hidden = !promotion || creating;
    document.getElementById('promotion-new-note').hidden = !(creating && promotion);
  }

  function drawFields() {
    var source = creating ? null : promotion;
    startsInput.value = source ? toLocalInput(source.starts_at) : '';
    endsInput.value = source ? toLocalInput(source.ends_at) : '';
    linkInput.value = source ? (source.link_url || '') : '';
    var max = options.line_max_length || 150;
    linesBox.textContent = '';
    languages.forEach(function (language, i) {
      var text = source && source.languages && source.languages[language.code] ? (source.languages[language.code].line_text || '') : '';
      var counter = el('span', { 'class': 'small text-muted', text: text.length + ' / ' + max });
      var input = el('input', {
        type: 'text', 'class': 'form-control', id: 'promotion-line-' + language.code, maxlength: max, value: text,
        placeholder: M.linePlace, 'data-line': language.code, 'data-input-for': 'lines.' + language.code,
        oninput: function () { counter.textContent = input.value.length + ' / ' + max; drawPreview(); }
      });
      linesBox.appendChild(el('div', { 'class': 'mb-3' }, [
        el('div', { 'class': 'd-flex justify-content-between align-items-end mb-1' }, [
          el('label', { 'class': 'form-label fw-semibold mb-0', 'for': input.id }, [language.name, i === 0 ? el('span', { 'class': 'badge bg-light text-dark border ms-2', text: M['default'] }) : null]),
          counter
        ]),
        input,
        el('div', { 'class': 'invalid-feedback d-block', 'data-error-for': 'lines.' + language.code })
      ]));
    });
  }

  function drawImages() {
    var saved = !creating && promotion;
    document.getElementById('promotion-images-later').hidden = !!saved;
    imagesBox.textContent = '';
    if (!saved) { return; }
    languages.forEach(function (language, i) {
      var url = promotion.languages && promotion.languages[language.code] ? promotion.languages[language.code].image_url : null;
      var file = el('input', { type: 'file', 'class': 'form-control form-control-sm', accept: 'image/*,.heic,.heif', 'data-crop': 'promotion-image', 'aria-label': M.choose + ' (' + language.name + ')', disabled: !allowed });
      var upload = el('button', { type: 'button', 'class': 'btn btn-sm btn-primary', disabled: true }, [el('i', { 'class': 'bi bi-upload' }), ' ' + M.upload]);
      var remove = url ? el('button', { type: 'button', 'class': 'btn btn-sm btn-outline-danger' }, [el('i', { 'class': 'bi bi-trash' }), ' ' + M.remove]) : null;
      file.addEventListener('change', function () { upload.disabled = !file.files.length; });
      upload.addEventListener('click', function () {
        if (!file.files.length) { notify('error', M.choose); return; }
        var body = new FormData();
        body.append('language_code', language.code);
        body.append('image', file.files[0]);
        upload.disabled = true;
        post(cfg.urls.imageUpload, body).then(function (result) {
          if (result.ok) { refresh(result.json.data); notify('success', result.json.message); return; }
          upload.disabled = false;
          notify('error', result.json.message || M.imageFailed);
        });
      });
      if (remove) {
        remove.addEventListener('click', function () {
          remove.disabled = true;
          post(cfg.urls.imageDelete, { language_code: language.code }).then(function (result) {
            if (result.ok) { refresh(result.json.data); notify('success', result.json.message); return; }
            remove.disabled = false;
            notify('error', result.json.message || M.imageFailed);
          });
        });
      }
      imagesBox.appendChild(el('div', { 'class': 'col-md-6' }, [
        el('div', { 'class': 'fw-semibold mb-1' }, [language.name, i === 0 ? el('span', { 'class': 'badge bg-light text-dark border ms-2', text: M['default'] }) : null]),
        el('div', { 'class': 'pr-image-box rounded border d-flex align-items-center justify-content-center mb-2' }, [
          url ? el('img', { src: url, alt: language.name }) : el('span', { 'class': 'small text-muted px-3 text-center', text: i === 0 ? M.noImage : M.imageFallback })
        ]),
        file,
        el('div', { 'class': 'd-flex gap-2 mt-2' }, [upload, remove])
      ]));
    });
  }

  function drawPreview() {
    var code = previewLanguage.value || (languages[0] && languages[0].code);
    var fallback = languages[0] ? languages[0].code : code;
    var lineOf = function (c) { var input = linesBox.querySelector('[data-line="' + c + '"]'); return input ? input.value.trim() : ''; };
    var line = lineOf(code) || lineOf(fallback);
    var box = document.getElementById('promotion-preview-line');
    box.textContent = line || M.previewEmpty;
    box.style.opacity = line ? '1' : '.5';
    var image = document.getElementById('promotion-preview-image');
    var texts = (!creating && promotion && promotion.languages) || {};
    var url = (texts[code] && texts[code].image_url) || (texts[fallback] && texts[fallback].image_url) || '';
    image.hidden = !url;
    if (url) { image.src = url; } else { image.removeAttribute('src'); }
  }

  function drawAll() {
    clearErrors();
    drawState();
    drawFields();
    drawImages();
    drawPreview();
  }

  /** After a write: the API's fresh answer */
  function refresh(data) {
    if (data && data.options) { options = data.options; languages = options.languages || languages; allowed = !!options.allowed; }
    promotion = data ? (data.promotion || null) : promotion;
    creating = !promotion;
    drawAll();
  }

  // ---------------------------------------------------------------- actions

  function save() {
    var body = {
      starts_at: toUtc(startsInput.value),
      ends_at: toUtc(endsInput.value),
      link_url: linkInput.value.trim(),
      lines: {}
    };
    Array.prototype.forEach.call(linesBox.querySelectorAll('[data-line]'), function (input) { body.lines[input.getAttribute('data-line')] = input.value; });
    var ask = Promise.resolve(true);
    if (creating && promotion) {
      body.replace = true;
      ask = confirmAsk(M.replaceAsk);
    } else if (!creating) {
      body.public_id = promotion.public_id;
    }
    ask.then(function (yes) {
      if (!yes) { return; }
      saveButton.disabled = true;
      post(cfg.urls.save, body).then(function (result) {
        saveButton.disabled = !allowed;
        if (result.ok) { refresh(result.json.data); notify('success', result.json.message); return; }
        showErrors(result.json.errors);
        notify('error', result.json.message || M.saveFailed);
      });
    });
  }

  saveButton.addEventListener('click', save);
  newButton.addEventListener('click', function () { creating = true; drawAll(); startsInput.focus(); });
  deleteButton.addEventListener('click', function () {
    if (!promotion) { return; }
    confirmAsk(M.deleteAsk).then(function (yes) {
      if (!yes) { return; }
      deleteButton.disabled = true;
      post(cfg.urls['delete'], { public_id: promotion.public_id }).then(function (result) {
        deleteButton.disabled = false;
        if (result.ok) { refresh(result.json.data); notify('success', result.json.message || M.deleted); return; }
        notify('error', result.json.message || M.saveFailed);
      });
    });
  });

  languages.forEach(function (language) { previewLanguage.appendChild(el('option', { value: language.code, text: language.name })); });
  previewLanguage.addEventListener('change', drawPreview);
  drawAll();
})(<?= json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
