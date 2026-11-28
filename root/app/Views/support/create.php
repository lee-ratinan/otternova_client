<?php
/**
 * The form of a new support ticket; see App\Controllers\Support::create(). scripts/support_form posts it to
 * admin/support/create and opens the ticket.
 * @var list<string> $categories Support::CATEGORIES
 */
$this->extend('_layout_admin');
$labels = (array) lang('Support.category');
$hints  = (array) lang('Support.category-hint');
?>
<?= $this->section('content') ?>
<section class="section">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-1"><?= esc(lang('Support.create.title')) ?></h5>
                    <p class="small text-muted"><?= esc(lang('Support.create.subtitle')) ?></p>
                    <form id="support-create-form" novalidate>
                        <div class="mb-3">
                            <label class="form-label" for="support-category"><?= esc(lang('Support.create.category')) ?></label>
                            <select class="form-select" id="support-category" name="category" required>
                                <option value=""><?= esc(lang('Support.create.choose')) ?></option>
                                <?php foreach ($categories as $code) : ?>
                                    <option value="<?= esc($code, 'attr') ?>"><?= esc((string) ($labels[$code] ?? $code)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text" id="support-category-hint" data-hints="<?= esc(json_encode($hints, JSON_UNESCAPED_UNICODE), 'attr') ?>"></div>
                            <div class="invalid-feedback" data-error-for="category"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="support-subject"><?= esc(lang('Support.create.subject')) ?></label>
                            <input type="text" class="form-control" id="support-subject" name="subject" maxlength="<?= \App\Controllers\Support::SUBJECT_MAX ?>" required>
                            <div class="invalid-feedback" data-error-for="subject"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="support-message"><?= esc(lang('Support.create.message')) ?></label>
                            <textarea class="form-control" id="support-message" name="message" rows="8" maxlength="<?= \App\Controllers\Support::MESSAGE_MAX ?>" required
                                      placeholder="<?= esc(lang('Support.create.message-placeholder'), 'attr') ?>"></textarea>
                            <div class="invalid-feedback" data-error-for="message"></div>
                            <div class="form-text"><?= esc(lang('Support.create.max', [\App\Controllers\Support::MESSAGE_MAX])) ?></div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a class="btn btn-outline-secondary" href="<?= base_url('admin/support') ?>"><?= esc(lang('Support.create.cancel')) ?></a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> <?= esc(lang('Support.create.submit')) ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
<?= view('scripts/support_form', ['ticketPublicId' => '', 'urls' => ['create' => base_url('admin/support/create')]]) ?>
</script>
<?= $this->endSection() ?>
