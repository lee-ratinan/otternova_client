<?php
/**
 * One support ticket of the session business; see App\Controllers\Support::ticket(). Otternova's replies are signed
 * Otternova Support. The reply form and the Mark resolved button are run by scripts/support_form, which posts to
 * admin/support/* and reloads.
 * @var array $ticket    v1/client/support/ticket's ticket
 * @var array $timeline  [{public_id, event_type (M message, R Otternova's reply, S status), event_text, from_status,
 *                       to_status, author_name, is_staff, is_own, created_at}], oldest first
 * @var bool  $can_reply false once the ticket is closed
 * @var array $badges    Support::STATUS_BADGES
 */
$this->extend('_layout_admin');
$statuses   = (array) lang('Support.status');
$categories = (array) lang('Support.category');
$status     = (string) ($ticket['ticket_status'] ?? '');
$publicId   = (string) ($ticket['public_id'] ?? '');
?>
<?= $this->section('content') ?>
<section class="section" id="support-view">
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <h5 class="card-title mb-0"><?= esc((string) ($ticket['subject'] ?? '')) ?></h5>
                    <div class="small text-muted"><?= esc((string) ($ticket['reference'] ?? '')) ?>
                        · <?= esc((string) ($categories[$ticket['category'] ?? ''] ?? '')) ?>
                        · <?= esc(lang('Support.view.opened-by', [(string) ($ticket['opened_by_name'] ?? '')])) ?> <?= localTimeTag($ticket['created_at'] ?? null) ?></div>
                </div>
                <span class="badge <?= esc($badges[$status] ?? 'bg-secondary', 'attr') ?>"><?= esc((string) ($statuses[$status] ?? $status)) ?></span>
            </div>
            <?php if ($status === 'W') : ?>
                <div class="alert alert-warning small py-2 mt-3 mb-0"><?= esc(lang('Support.view.waiting-note')) ?></div>
            <?php elseif ($status === 'R') : ?>
                <div class="alert alert-success small py-2 mt-3 mb-0"><?= esc(lang('Support.view.resolved-note')) ?></div>
            <?php elseif ($status === 'C') : ?>
                <div class="alert alert-secondary small py-2 mt-3 mb-0"><?= esc(lang('Support.view.closed-note')) ?>
                    <a href="<?= base_url('admin/support/create') ?>"><?= esc(lang('Support.list.add')) ?></a></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <ul class="list-group list-group-flush" id="support-timeline">
                <?php foreach ($timeline as $event) :
                    $type = (string) ($event['event_type'] ?? ''); ?>
                    <?php if ($type === 'S') : ?>
                        <li class="list-group-item px-0 small text-muted"><i class="bi bi-arrow-right-circle"></i>
                            <?= esc(lang('Support.timeline.status-' . ($event['to_status'] ?? ''), [
                                ! empty($event['is_staff']) ? lang('Support.timeline.otternova') : ((string) ($event['author_name'] ?? '') ?: lang('Support.timeline.unknown')),
                            ])) ?> · <?= localTimeTag($event['created_at'] ?? null) ?></li>
                    <?php else :
                        $staff  = ! empty($event['is_staff']);
                        $author = $staff ? lang('Support.timeline.otternova') : ((string) ($event['author_name'] ?? '') ?: lang('Support.timeline.unknown')); ?>
                        <li class="list-group-item px-0">
                            <div class="small <?= $staff ? 'text-primary' : 'text-muted' ?>">
                                <i class="bi <?= $staff ? 'bi-life-preserver' : 'bi-person' ?>"></i> <strong><?= esc($author) ?></strong> · <?= localTimeTag($event['created_at'] ?? null) ?>
                            </div>
                            <div class="mt-1 <?= $staff ? 'border-start border-3 border-primary ps-2' : '' ?>" style="white-space: pre-line;"><?= esc((string) ($event['event_text'] ?? '')) ?></div>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <?php if ($can_reply) : ?>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-2"><?= esc(lang('Support.reply.title')) ?></h5>
                <form id="support-reply-form" novalidate>
                    <textarea class="form-control" name="message" rows="5" maxlength="<?= \App\Controllers\Support::MESSAGE_MAX ?>" required
                              placeholder="<?= esc(lang('Support.reply.placeholder'), 'attr') ?>"></textarea>
                    <div class="invalid-feedback" data-error-for="message"></div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
                        <span class="form-text"><?= esc(lang('Support.create.max', [\App\Controllers\Support::MESSAGE_MAX])) ?></span>
                        <div class="d-flex flex-wrap justify-content-end gap-2 ms-auto">
                            <?php if ($status !== 'R') : ?>
                                <button type="button" class="btn btn-outline-success" data-support-resolve><i class="bi bi-check2-circle"></i> <?= esc(lang('Support.reply.resolve')) ?></button>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> <?= esc(lang('Support.reply.send')) ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</section>
<script>
<?= view('scripts/support_form', [
    'ticketPublicId' => $publicId,
    'urls'           => ['reply' => base_url('admin/support/reply'), 'resolve' => base_url('admin/support/resolve')],
]) ?>
</script>
<?= $this->endSection() ?>
