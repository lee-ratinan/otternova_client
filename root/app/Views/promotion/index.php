<?php
/**
 * The announcement the session business shows on its own mart pages (Promotion::index()): when it shows, the line at
 * the top of the pages and the popup image, each per language of its pages. Drawn and kept by scripts/promotion from
 * $data; the times and lines are saved with one button, each image is uploaded and removed on its own (once saved).
 *
 * @var array  $data     v1/client/promotion: promotion (or null), options
 * @var string $planName the name of the business's plan
 * @var array  $urls     save, imageUpload, imageDelete, delete, plans, mart
 */
$this->extend('_layout_admin');
$options = (array) ($data['options'] ?? []);
$allowed = (bool) ($options['allowed'] ?? false);
$maxDays = (int) ($options['max_days'] ?? 90);
$image   = (array) ($options['image'] ?? ['width' => 700, 'height' => 500]);
?>
<?= $this->section('content') ?>
<style>
    #promotion-page [data-error-for]:empty { display: none !important; }
    #promotion-page .pr-image-box { aspect-ratio: 7 / 5; background: repeating-conic-gradient(#e9ecef 0% 25%, #fff 0% 50%) 50% / 16px 16px; }
    #promotion-page .pr-image-box img { width: 100%; height: 100%; object-fit: cover; }
    #promotion-page .pr-line-preview { padding: .4rem 2.5rem; text-align: center; font-size: .875rem; background: #ff7533; color: #fff; border-radius: .375rem; }
    #promotion-page .pr-sticky { position: sticky; top: 5rem; }
</style>

<section class="section" id="promotion-page">
    <?php if (! $allowed): ?>
        <div class="alert alert-info d-flex flex-wrap align-items-center gap-2" role="status">
            <i class="bi bi-stars"></i>
            <span><?= esc(lang('Promotion.not-on-plan', [$planName])) ?></span>
            <?php if (isBusinessOwner()): ?>
                <a class="alert-link ms-auto" href="<?= esc($urls['plans'], 'attr') ?>"><?= lang('Promotion.upgrade') ?></a>
            <?php endif ?>
        </div>
    <?php endif ?>

    <div class="row g-4">
        <div class="col-xl-8">
            <?php // ---- when ---- ?>
            <div class="card mb-4">
                <div class="card-header d-flex align-items-start justify-content-between gap-2">
                    <div>
                        <h5 class="card-title"><?= lang('Promotion.when.title') ?></h5>
                        <p class="card-subtitle"><?= lang('Promotion.when.subtitle', [$maxDays]) ?></p>
                    </div>
                    <span class="badge" id="promotion-state"></span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="promotion-starts"><?= lang('Promotion.when.starts') ?></label>
                            <input type="datetime-local" class="form-control" id="promotion-starts" data-input-for="starts_at">
                            <div class="form-text"><?= lang('Promotion.when.starts-help') ?></div>
                            <div class="invalid-feedback d-block" data-error-for="starts_at"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="promotion-ends"><?= lang('Promotion.when.ends') ?></label>
                            <input type="datetime-local" class="form-control" id="promotion-ends" data-input-for="ends_at" required>
                            <div class="form-text"><?= lang('Promotion.when.ends-help', [$maxDays]) ?></div>
                            <div class="invalid-feedback d-block" data-error-for="ends_at"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="promotion-link"><?= lang('Promotion.line.link') ?></label>
                            <input type="url" class="form-control" id="promotion-link" data-input-for="link_url" placeholder="https://" maxlength="<?= (int) ($options['link_max_length'] ?? 500) ?>">
                            <div class="form-text"><?= lang('Promotion.line.link-help') ?></div>
                            <div class="invalid-feedback d-block" data-error-for="link_url"></div>
                        </div>
                    </div>
                </div>
            </div>

            <?php // ---- the line ---- ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title"><?= lang('Promotion.line.title') ?></h5>
                    <p class="card-subtitle"><?= lang('Promotion.line.subtitle') ?></p>
                </div>
                <div class="card-body">
                    <div id="promotion-lines"></div>
                    <div class="invalid-feedback d-block" data-error-for="lines"></div>
                </div>
            </div>

            <?php // ---- the popup image ---- ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title"><?= lang('Promotion.image.title') ?></h5>
                    <p class="card-subtitle"><?= lang('Promotion.image.subtitle', [(int) $image['width'], (int) $image['height']]) ?></p>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-0" id="promotion-images-later"><i class="bi bi-info-circle"></i> <?= lang('Promotion.image.save-first') ?></p>
                    <div class="row g-4" id="promotion-images"></div>
                </div>
            </div>
        </div>

        <?php // ---- preview and actions ---- ?>
        <div class="col-xl-4">
            <div class="pr-sticky">
                <div class="card mb-3">
                    <div class="card-header d-flex align-items-center justify-content-between gap-2">
                        <h5 class="card-title mb-0"><?= lang('Promotion.preview.title') ?></h5>
                        <select class="form-select form-select-sm w-auto" id="promotion-preview-language" aria-label="<?= esc(lang('Promotion.preview.language'), 'attr') ?>"></select>
                    </div>
                    <div class="card-body">
                        <div class="pr-line-preview mb-2" id="promotion-preview-line"></div>
                        <div class="pr-image-box rounded border" id="promotion-preview-image-box"><img alt="" id="promotion-preview-image" hidden></div>
                        <p class="small text-muted mt-2 mb-0"><?= lang('Promotion.preview.help') ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body d-flex flex-wrap align-items-center gap-2">
                        <button type="button" class="btn btn-primary" id="promotion-save"<?= $allowed ? '' : ' disabled' ?>><i class="bi bi-check-lg"></i> <span><?= lang('Promotion.save') ?></span></button>
                        <button type="button" class="btn btn-outline-primary" id="promotion-new" hidden<?= $allowed ? '' : ' disabled' ?>><i class="bi bi-plus-lg"></i> <?= lang('Promotion.start-new') ?></button>
                        <button type="button" class="btn btn-outline-danger" id="promotion-delete" hidden><i class="bi bi-trash"></i> <?= lang('Promotion.delete') ?></button>
                        <a href="<?= esc($urls['mart'], 'attr') ?>" class="btn btn-link ms-auto px-0" target="_blank" rel="noopener"><?= lang('Promotion.view-pages') ?> <i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                    <div class="card-footer small text-muted" id="promotion-new-note" hidden><i class="bi bi-exclamation-triangle"></i> <?= lang('Promotion.new-note') ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
<?= view('scripts/promotion', ['data' => $data, 'urls' => $urls]) ?>
</script>
<?= $this->endSection() ?>
