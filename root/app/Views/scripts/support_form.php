<?php
/**
 * The forms of support/create and support/view: the new ticket form posts { subject, category, message } to
 * urls.create and opens the ticket; the reply form posts { public_id, message } to urls.reply, Mark resolved
 * { public_id } to urls.resolve after confirming, then the page reloads. Errors of the API are shown under their
 * fields. The category select shows a hint of what each category is for.
 *
 * @var string $ticketPublicId '' on the create page
 * @var array  $urls           ['create' => ...] or ['reply' => ..., 'resolve' => ...]
 */
$config = [
    'ticket'   => $ticketPublicId,
    'urls'     => $urls,
    'messages' => [
        'failed'         => lang('Support.view.save-failed'),
        'confirmResolve' => lang('Support.reply.confirm-resolve'),
    ],
    'csrf'     => ['header' => csrf_header(), 'hash' => csrf_hash()],
];
?>
(function (cfg) {
  'use strict';
  var csrfHash = cfg.csrf.hash;

  function notify(type, text) {
    if (!text) { return; }
    if (window.toastr) { window.toastr[type](text); } else if (type === 'error') { window.alert(text); }
  }

  function post(url, body) {
    var headers = { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    headers[cfg.csrf.header] = csrfHash;
    return fetch(url, { method: 'POST', headers: headers, credentials: 'same-origin', body: JSON.stringify(body) })
      .then(function (response) {
        return response.json().catch(function () { return {}; }).then(function (json) {
          if (json.csrf_hash) { csrfHash = json.csrf_hash; }
          if (json.redirect && !json.success && json.status === 'error') { window.location.href = json.redirect; } // session expired
          return { ok: response.ok && !!json.success, json: json };
        });
      });
  }

  /** Clear the form's errors, then show the API's under their fields */
  function showErrors(form, errors) {
    form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
    Object.keys(errors || {}).forEach(function (name) {
      var field = form.elements[name];
      var feedback = form.querySelector('[data-error-for="' + name + '"]');
      if (field) { field.classList.add('is-invalid'); }
      if (feedback) { feedback.textContent = errors[name]; }
    });
  }

  function submit(form, url, body, button) {
    button.disabled = true;
    return post(url, body).then(function (result) {
      if (!result.ok) {
        showErrors(form, result.json.errors);
        notify('error', result.json.message || cfg.messages.failed);
        button.disabled = false;
        return;
      }
      notify('success', result.json.message);
      if (result.json.redirect) { window.location.href = result.json.redirect; } else { window.location.reload(); }
    }).catch(function () { notify('error', cfg.messages.failed); button.disabled = false; });
  }

  function required(form, names) {
    var errors = {};
    names.forEach(function (name) {
      if (!String(form.elements[name].value || '').trim()) { errors[name] = form.elements[name].validationMessage || ' '; }
    });
    showErrors(form, errors);
    return Object.keys(errors).length === 0;
  }

  function init() {
    var create = document.getElementById('support-create-form');
    if (create) {
      var select = create.elements.category;
      var hint = document.getElementById('support-category-hint');
      var hints = {};
      try { hints = JSON.parse(hint.getAttribute('data-hints') || '{}'); } catch (e) { hints = {}; }
      select.addEventListener('change', function () { hint.textContent = hints[select.value] || ''; });
      create.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!required(create, ['category', 'subject', 'message'])) { return; }
        submit(create, cfg.urls.create, {
          category: select.value, subject: create.elements.subject.value, message: create.elements.message.value
        }, create.querySelector('[type="submit"]'));
      });
    }

    var reply = document.getElementById('support-reply-form');
    if (reply) {
      reply.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!required(reply, ['message'])) { return; }
        submit(reply, cfg.urls.reply, { public_id: cfg.ticket, message: reply.elements.message.value }, reply.querySelector('[type="submit"]'));
      });
      var resolve = reply.querySelector('[data-support-resolve]');
      if (resolve) {
        resolve.addEventListener('click', function () {
          if (!window.confirm(cfg.messages.confirmResolve)) { return; }
          submit(reply, cfg.urls.resolve, { public_id: cfg.ticket }, resolve);
        });
      }
    }
  }

  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})(<?= json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>);
