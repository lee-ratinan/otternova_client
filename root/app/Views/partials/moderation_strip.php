<?php
/**
 * A line above every page of the admin layout while Otternova has flagged, blocked or removed the session business, or
 * it awaits re-review, to its owners and managers, with a link to the business page and its full banner
 * (partials/moderation_notice). From the session business: it is fetched afresh on sign-in, on switching business and
 * on the business page.
 */
$business = session('business');
$business = is_array($business) ? $business : [];
if (! in_array((string) ($business['client_role'] ?? ''), ['O', 'M'], true)) {
    return;
}
$review     = (string) ($business['business']['review_status'] ?? '');
$moderation = (string) ($business['business']['moderation_status'] ?? '');
$state      = match (true) {
    'R' === $moderation => 'R',
    'B' === $moderation => 'B',
    'F' === $review     => 'F',
    'P' === $review     => 'P',
    default             => '',
};
if ('' === $state) {
    return;
}
$tone = ['R' => 'danger', 'B' => 'danger', 'F' => 'warning', 'P' => 'info'][$state];
?>
<div class="alert alert-<?= $tone ?> py-2 d-flex flex-wrap align-items-center gap-2" role="alert" data-moderation-strip="<?= $state ?>">
    <span class="fw-semibold"><?= esc(lang('Moderation.title.' . $state)) ?>:</span>
    <span><?= esc(lang('Moderation.strip.' . $state)) ?></span>
    <a class="alert-link ms-auto" href="<?= base_url('admin/business') ?>"><?= esc(lang('Moderation.strip-link')) ?></a>
</div>
