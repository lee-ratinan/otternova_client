<?php
/**
 * The banner of Otternova's review and moderation of the session business or one of its products and services, from
 * what the API gives with it: review_status (U, A, F, P), moderation_status (N, B, R) and moderation_notice (the last
 * flag, block or removal: event_action, reason_code, client_message, created_at; null when nothing stands). Nothing
 * shows while it is unreviewed or approved and neither blocked nor removed.
 *
 * @var string     $subject          'artifact' or 'business'
 * @var string     $reviewStatus
 * @var string     $moderationStatus
 * @var array|null $notice
 * @var string     $locale
 */
$state = match (true) {
    'R' === $moderationStatus => 'R',
    'B' === $moderationStatus => 'B',
    'F' === $reviewStatus     => 'F',
    'P' === $reviewStatus     => 'P',
    default                   => '',
};
if ('' === $state) {
    return;
}
$tone    = ['R' => 'danger', 'B' => 'danger', 'F' => 'warning', 'P' => 'info'][$state];
$icon    = ['R' => 'bi-trash', 'B' => 'bi-slash-circle', 'F' => 'bi-flag', 'P' => 'bi-hourglass-split'][$state];
$notice  = is_array($notice ?? null) ? $notice : null;
$reason  = (string) ($notice['reason_code'] ?? '');
$message = trim((string) ($notice['client_message'] ?? ''));
$when    = (string) ($notice['created_at'] ?? '');
?>
<div class="alert alert-<?= $tone ?> d-flex gap-3 mb-4" role="alert" data-moderation-notice="<?= $state ?>">
    <i class="bi <?= $icon ?> fs-4 flex-shrink-0"></i>
    <div>
        <h6 class="alert-heading mb-1"><?= esc(lang('Moderation.title.' . $state)) ?></h6>
        <p class="mb-1"><?= esc(lang('Moderation.body.' . $subject . '.' . $state)) ?></p>
        <?php if ('B' === $state && 'P' === $reviewStatus): ?>
            <p class="mb-1 fw-semibold"><?= esc(lang('Moderation.pending-too')) ?></p>
        <?php endif ?>
        <?php if ('' !== $reason): ?>
            <p class="mb-1"><span class="fw-semibold"><?= esc(lang('Moderation.reason')) ?>:</span>
                <?= esc(lang('Moderation.reason_code.' . $reason)) ?></p>
        <?php endif ?>
        <?php if ('' !== $message): ?>
            <p class="mb-1"><span class="fw-semibold"><?= esc(lang('Moderation.message')) ?>:</span></p>
            <blockquote class="mb-1 ps-3 border-start" style="white-space: pre-line;"><?= esc($message) ?></blockquote>
        <?php endif ?>
        <?php if ('' !== $when && false !== ($date = formatDate($when, $locale))): ?>
            <p class="mb-0 small opacity-75"><?= esc(lang('Moderation.on', [$date])) ?></p>
        <?php endif ?>
    </div>
</div>
