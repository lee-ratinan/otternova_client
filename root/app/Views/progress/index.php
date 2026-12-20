<?php
/**
 * The setup guide (Progress::index()): a progress bar, then the steps of the business's plan by phase, each filled in
 * by the script below from admin/progress/check/{step}, so each loads (or fails) apart. The steps of a phase hang on a
 * track that fills in as they are done. A step made of details (business, website) lists them in a popup; a step that
 * does not apply to the business (shipping with no physical products) is shown disabled.
 *
 * @var array<string, list<string>> $phases       phase => its steps shown, in order
 * @var bool                         $paid         whether the business is on a paid plan
 * @var string                       $businessName the session business
 * @var string                       $checkUrl     admin/progress/check/, the step appended
 * @var string                       $locale
 */

use App\Controllers\Progress;

$this->extend('_layout_admin');

$number = 0;
?>
<?= $this->section('content') ?>
<style>
    /* the dots and the next step take the theme's accent, the colour of its primary buttons */
    #progress { --pg-dot: 2.25rem; --pg-track: 2px; --pg-accent: var(--accent-color, var(--bs-primary)); --pg-on-accent: var(--contrast-color, #fff);
        --pg-next-bg: color-mix(in srgb, var(--pg-accent) 9%, var(--bs-body-bg)); }
    /* the theme goes dark by data-theme, which Bootstrap's own dark colours do not follow: those used here, as Bootstrap sets them */
    [data-theme=dark] #progress {
        --bs-border-color: #495057; --bs-secondary-color: rgba(222, 226, 230, .75); --bs-secondary-bg: #343a40;
        --bs-primary-text-emphasis: #6ea8fe; --bs-primary-bg-subtle: #031633; --bs-primary-border-subtle: #084298;
        --bs-secondary-text-emphasis: #a7acb1; --bs-secondary-bg-subtle: #161719; --bs-secondary-border-subtle: #41464b;
        --bs-warning-text-emphasis: #ffda6a; --bs-warning-bg-subtle: #332701; --bs-warning-border-subtle: #997404;
    }
    #progress .pg-steps { list-style: none; margin: 0; padding: 0 1rem .5rem; }
    #progress .pg-step { position: relative; display: flex; align-items: flex-start; gap: 1rem; padding: 1rem .75rem; border-radius: var(--bs-border-radius-lg); }
    /* the track: from this step's dot down to the next one's, green once this step is done */
    #progress .pg-step:not(:last-child)::before {
        content: ""; position: absolute; left: calc(.75rem + var(--pg-dot) / 2 - var(--pg-track) / 2);
        top: calc(1rem + var(--pg-dot)); bottom: -1rem; width: var(--pg-track); background: var(--bs-border-color);
    }
    #progress .pg-step[data-state="done"]:not(:last-child)::before { background: var(--bs-success); }
    #progress .pg-step.pg-next { background: var(--pg-next-bg); }
    /* the text stays beside the dot, clear of the track, and pushes the button to the right edge */
    #progress .pg-body { flex: 1 1 0; min-width: 0; overflow-wrap: anywhere; }
    #progress .pg-open { margin-left: auto; }
    #progress .pg-icon { color: var(--pg-accent); }
    #progress .pg-dot {
        position: relative; z-index: 1; flex: 0 0 var(--pg-dot); width: var(--pg-dot); height: var(--pg-dot);
        display: inline-flex; align-items: center; justify-content: center; border-radius: 50%;
        font-weight: 600; font-variant-numeric: tabular-nums; color: var(--pg-on-accent); background: var(--pg-accent);
        box-shadow: 0 0 0 4px var(--bs-body-bg);
    }
    #progress .pg-step.pg-next .pg-dot { box-shadow: 0 0 0 4px var(--pg-next-bg); }
    #progress .pg-step[data-state="done"] .pg-dot { background: var(--bs-success); color: #fff; }
    #progress .pg-step[data-state="na"] .pg-dot { background: var(--bs-secondary-bg); color: var(--bs-secondary-color); }
    #progress .pg-step[data-state="error"] .pg-dot { background: var(--bs-danger); color: #fff; }
    #progress .pg-step[data-state="na"] .pg-body { opacity: .7; }
    #progress .pg-tag {
        display: inline-block; padding: .2rem .55rem; border-radius: 2rem; font-size: .75rem; font-weight: 600; line-height: 1.2;
        color: var(--bs-secondary-text-emphasis); background: var(--bs-secondary-bg-subtle); border: 1px solid var(--bs-secondary-border-subtle);
    }
    #progress .pg-tag-paid { color: var(--bs-primary-text-emphasis); background: var(--bs-primary-bg-subtle); border-color: var(--bs-primary-border-subtle); }
    #progress .pg-tag-na { color: var(--bs-warning-text-emphasis); background: var(--bs-warning-bg-subtle); border-color: var(--bs-warning-border-subtle); }
    #progress .pg-details { padding: 0; border: 0; background: none; color: inherit; font: inherit; text-decoration: underline dotted; text-underline-offset: .2em; }
    #progress .pg-details:hover, #progress .pg-details:focus-visible { text-decoration-style: solid; }
    #progress .pg-step .btn.disabled { pointer-events: none; }
    #progress-details .pg-detail-icon { width: 1.5rem; flex: 0 0 1.5rem; text-align: center; }
    @media (max-width: 575.98px) {
        #progress .pg-steps { padding: 0 .25rem .5rem; }
        #progress .pg-step { flex-wrap: wrap; gap: .75rem; }
        /* the rest of the dot's row, so only the button wraps, below the text */
        #progress .pg-body { flex-basis: calc(100% - var(--pg-dot) - .75rem); }
    }
</style>

<div class="page-progress" id="progress">
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-start gap-3 mb-3">
                <div class="me-auto">
                    <h4 class="mb-1"><?= esc(lang('Progress.title', [$businessName])) ?></h4>
                    <p class="text-muted mb-0"><?= esc(lang('Progress.subtitle')) ?></p>
                </div>
                <span class="pg-tag<?= $paid ? ' pg-tag-paid' : '' ?> fs-6"><?= esc(lang($paid ? 'Progress.plan.paid' : 'Progress.plan.free')) ?></span>
            </div>
            <div class="d-flex justify-content-between small mb-1">
                <span data-progress-label><?= esc(lang('Progress.loading')) ?></span>
                <span class="fw-semibold" data-progress-percent></span>
            </div>
            <div class="progress" role="progressbar" aria-label="<?= esc(lang('Progress.bar-label'), 'attr') ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-progress-bar>
                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"></div>
            </div>
            <div class="alert alert-success mt-3 mb-0 d-none" role="status" data-progress-complete>
                <i class="bi bi-check2-circle"></i> <?= esc(lang('Progress.complete')) ?>
            </div>
            <div class="mt-3 d-none" data-progress-next>
                <span class="text-muted small"><?= esc(lang('Progress.next')) ?></span>
                <a href="#" class="btn btn-primary btn-sm ms-2" data-progress-next-link><i class="bi bi-arrow-right"></i> <span></span></a>
            </div>
        </div>
    </div>

    <?php foreach ($phases as $phase => $steps) : ?>
        <div class="card mb-3" data-phase="<?= esc($phase, 'attr') ?>">
            <div class="card-header d-flex align-items-center">
                <h6 class="card-title mb-0 me-auto"><?= esc(lang('Progress.phase.' . $phase . '.title')) ?></h6>
                <span class="small text-muted" data-phase-count></span>
            </div>
            <div class="card-body pb-0">
                <p class="text-muted small mb-1"><?= esc(lang('Progress.phase.' . $phase . '.text')) ?></p>
            </div>
            <ol class="pg-steps">
                <?php foreach ($steps as $step) :
                    [$url, $icon, $required, $for] = Progress::STEPS[$step];
                    $number++;
                    $title = lang('Progress.step.' . $step . '.title');
                    ?>
                    <li class="pg-step" data-step="<?= esc($step, 'attr') ?>" data-required="<?= $required ? '1' : '0' ?>"
                        data-title="<?= esc($title, 'attr') ?>" data-url="<?= esc(base_url($url), 'attr') ?>">
                        <span class="pg-dot" data-step-badge aria-hidden="true">
                            <span data-step-number><?= $number ?></span>
                            <i class="bi bi-check-lg d-none" data-step-tick></i>
                        </span>
                        <div class="pg-body">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <i class="bi <?= $icon ?> pg-icon" aria-hidden="true"></i>
                                <span class="fw-semibold"><?= esc($title) ?></span>
                                <?php if (! $required) : ?>
                                    <span class="pg-tag" data-tag-optional><?= esc(lang('Progress.optional')) ?></span>
                                <?php endif; ?>
                                <span class="pg-tag pg-tag-na d-none" data-tag-na><?= esc(lang('Progress.not-applicable')) ?></span>
                                <?php if ('paid' === $for) : ?>
                                    <span class="pg-tag pg-tag-paid"><?= esc(lang('Progress.paid-only')) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="text-muted small mt-1"><?= esc(lang('Progress.step.' . $step . '.text')) ?></div>
                            <div class="small mt-1" data-step-note>
                                <span class="placeholder-glow" aria-hidden="true"><span class="placeholder col-4"></span></span>
                                <span class="visually-hidden"><?= esc(lang('Progress.loading')) ?></span>
                            </div>
                        </div>
                        <a href="<?= esc(base_url($url), 'attr') ?>" class="btn btn-sm btn-primary flex-shrink-0 pg-open" data-step-link>
                            <?= esc(lang('Progress.open')) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php endforeach; ?>

    <?php // the details of a step (business, website), filled in by the script from the step's check ?>
    <div class="modal fade" id="progress-details" tabindex="-1" aria-labelledby="progress-details-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="progress-details-title"></h5>
                        <div class="small text-muted" data-details-count></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= esc(lang('Progress.details-close'), 'attr') ?>"></button>
                </div>
                <ul class="list-group list-group-flush" data-details-list></ul>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><?= esc(lang('Progress.details-close')) ?></button>
                    <a href="#" class="btn btn-primary" data-details-link><?= esc(lang('Progress.open')) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function (cfg) {
    'use strict';
    var csrfHash = cfg.csrf.hash;
    var root = document.getElementById('progress');
    var steps = Array.prototype.slice.call(root.querySelectorAll('[data-step]'));
    var modalEl = document.getElementById('progress-details');

    // the popup of a step's details: each with whether it is filled in, the optional ones marked
    function showDetails(item) {
        var details = item._details || [];
        modalEl.querySelector('#progress-details-title').textContent = item.getAttribute('data-title');
        modalEl.querySelector('[data-details-count]').textContent = item._note || '';
        modalEl.querySelector('[data-details-link]').href = item.getAttribute('data-url');
        var list = modalEl.querySelector('[data-details-list]');
        list.innerHTML = '';
        details.forEach(function (detail) {
            var li = document.createElement('li');
            li.className = 'list-group-item d-flex align-items-center gap-2';
            var icon = document.createElement('i');
            icon.className = 'pg-detail-icon bi ' + (detail.done ? 'bi-check-circle-fill text-success' : 'bi-circle text-secondary');
            icon.setAttribute('aria-hidden', 'true');
            var label = document.createElement('span');
            label.className = 'me-auto';
            label.textContent = detail.label;
            li.appendChild(icon);
            li.appendChild(label);
            if (detail.optional) {
                var tag = document.createElement('span');
                tag.className = 'pg-tag';
                tag.textContent = cfg.optional;
                li.appendChild(tag);
            }
            var state = document.createElement('span');
            state.className = 'small ' + (detail.done ? 'text-success' : 'text-body-secondary');
            state.textContent = detail.done ? cfg.detailDone : cfg.detailTodo;
            li.appendChild(state);
            list.appendChild(li);
        });
        if (window.bootstrap) { window.bootstrap.Modal.getOrCreateInstance(modalEl).show(); }
    }

    // the dot, tags, note and button of a step by its state: done, todo, optional, na (not applicable) or error
    function show(item, state, note, details, required) {
        item.setAttribute('data-state', state);
        if (typeof required === 'boolean') { item.setAttribute('data-required', required ? '1' : '0'); }
        item._details = details || null;
        item._note = note || '';

        item.querySelector('[data-step-number]').classList.toggle('d-none', state === 'done');
        item.querySelector('[data-step-tick]').classList.toggle('d-none', state !== 'done');
        var optionalTag = item.querySelector('[data-tag-optional]');
        if (optionalTag) { optionalTag.classList.toggle('d-none', state === 'na' || item.getAttribute('data-required') === '1'); }
        item.querySelector('[data-tag-na]').classList.toggle('d-none', state !== 'na');

        var box = item.querySelector('[data-step-note]');
        box.innerHTML = '';
        var tone = state === 'done' ? 'text-success' : (state === 'todo' ? 'text-warning-emphasis' : (state === 'error' ? 'text-danger' : 'text-body-secondary'));
        var text;
        if (details && details.length) {
            text = document.createElement('button');
            text.type = 'button';
            text.className = 'pg-details ' + tone;
            text.setAttribute('aria-haspopup', 'dialog');
            text.setAttribute('title', cfg.detailsOpen);
            text.innerHTML = '<i class="bi bi-list-check me-1" aria-hidden="true"></i>';
            text.appendChild(document.createTextNode(note || ''));
            text.addEventListener('click', function () { showDetails(item); });
        } else {
            text = document.createElement('span');
            text.className = tone;
            text.textContent = note || '';
        }
        box.appendChild(text);
        if (state === 'error') {
            var retry = document.createElement('button');
            retry.type = 'button';
            retry.className = 'btn btn-link btn-sm p-0 ms-2 align-baseline';
            retry.textContent = cfg.retry;
            retry.addEventListener('click', function () { load(item).then(summarise); });
            box.appendChild(retry);
        }

        var link = item.querySelector('[data-step-link]');
        var off = state === 'na';
        link.classList.toggle('disabled', off);
        if (off) {
            link.setAttribute('aria-disabled', 'true');
            link.setAttribute('tabindex', '-1');
        } else {
            link.removeAttribute('aria-disabled');
            link.removeAttribute('tabindex');
        }
    }

    function load(item) {
        var headers = {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'};
        headers[cfg.csrf.header] = csrfHash;
        return fetch(cfg.url + encodeURIComponent(item.getAttribute('data-step')), {method: 'POST', headers: headers, credentials: 'same-origin'})
            .then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (json) { return {ok: response.ok, json: json}; });
            })
            .then(function (result) {
                var json = result.json || {};
                if (json.csrf_hash) { csrfHash = json.csrf_hash; }
                if (json.redirect && json.status === 'error') { window.location.href = json.redirect; return; } // session expired
                if (!result.ok || !json.success) { show(item, 'error', json.message || cfg.failed); return; }
                show(item, json.state, json.note, json.items, json.required);
            })
            .catch(function () { show(item, 'error', cfg.failed); });
    }

    // the bar counts the required steps that apply; the next step is the first required one still to do, else the
    // first optional
    function summarise() {
        var applies = function (item) { return item.getAttribute('data-state') !== 'na'; };
        var required = steps.filter(function (item) { return applies(item) && item.getAttribute('data-required') === '1'; });
        var done = required.filter(function (item) { return item.getAttribute('data-state') === 'done'; }).length;
        var percent = required.length ? Math.round(done * 100 / required.length) : 100;
        root.querySelector('[data-progress-label]').textContent = cfg.label.replace('{0}', done).replace('{1}', required.length);
        root.querySelector('[data-progress-percent]').textContent = percent + '%';
        var bar = root.querySelector('[data-progress-bar]');
        bar.setAttribute('aria-valuenow', String(percent));
        var fill = bar.querySelector('.progress-bar');
        fill.style.width = percent + '%';
        fill.classList.toggle('bg-success', percent === 100);

        root.querySelectorAll('[data-phase]').forEach(function (phase) {
            var items = Array.prototype.filter.call(phase.querySelectorAll('[data-step]'), applies);
            var finished = items.filter(function (item) { return item.getAttribute('data-state') === 'done'; }).length;
            phase.querySelector('[data-phase-count]').textContent = cfg.phaseCount.replace('{0}', finished).replace('{1}', items.length);
        });

        var pending = steps.filter(function (item) { return !item.hasAttribute('data-state'); }).length > 0;
        var next = required.filter(function (item) { return item.getAttribute('data-state') === 'todo'; })[0]
            || steps.filter(function (item) { return item.getAttribute('data-state') === 'optional'; })[0];
        steps.forEach(function (item) { item.classList.toggle('pg-next', item === next); });
        var nextBox = root.querySelector('[data-progress-next]');
        nextBox.classList.toggle('d-none', pending || !next);
        if (next) {
            var link = nextBox.querySelector('[data-progress-next-link]');
            link.href = next.getAttribute('data-url');
            link.querySelector('span').textContent = next.getAttribute('data-title');
        }
        root.querySelector('[data-progress-complete]').classList.toggle('d-none', pending || done < required.length);
        if (!pending) { fill.classList.remove('progress-bar-striped', 'progress-bar-animated'); }
    }

    // one at a time, as the CSRF token may change with each answer
    steps.reduce(function (chain, item) {
        return chain.then(function () { return load(item); }).then(summarise);
    }, Promise.resolve());
})(<?= json_encode([
    'url'         => $checkUrl,
    'failed'      => lang('Progress.load-failed'),
    'retry'       => lang('Progress.retry'),
    'optional'    => lang('Progress.optional'),
    'detailsOpen' => lang('Progress.details-open'),
    'detailDone'  => lang('Progress.details-state.done'),
    'detailTodo'  => lang('Progress.details-state.todo'),
    'label'       => lang('Progress.bar', ['{0}', '{1}']),
    'phaseCount'  => lang('Progress.phase-count', ['{0}', '{1}']),
    'csrf'        => ['header' => csrf_header(), 'hash' => csrf_hash()],
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>);
</script>
<?= $this->endSection() ?>
