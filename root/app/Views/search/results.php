<?php
/**
 * The full results of the header's search box; see App\Controllers\Search::index(). The All tab shows
 * Search::ALL_LIMIT of each type, a type's tab Search::PAGE_LENGTH a page.
 * @var string      $query    the query searched (a type prefix taken off)
 * @var string      $rawQuery ?q= as typed
 * @var string|null $type     the tab: one of Search::TYPES, null for All
 * @var int         $page     the page of a type's tab, from 1
 * @var bool        $archived whether archived records are in
 * @var bool        $tooShort whether the query is shorter than Search::MIN_LENGTH
 * @var array       $results  type => {total, failed, items: [{title, subtitle, meta, date, status, status_class, url}]}
 * @var array|null  $exact    {title, url, type}: the one record the query names exactly
 * @var array       $labels   type => its name
 */

use App\Controllers\Search;

$this->extend('_layout_admin');

// the text, escaped, with every match of the query marked
$mark = static function (string $text) use ($query): string {
    if ('' === $query) {
        return esc($text);
    }
    $out    = '';
    $lower  = mb_strtolower($text);
    $needle = mb_strtolower($query);
    $length = mb_strlen($needle);
    $at     = 0;
    while (false !== ($found = mb_strpos($lower, $needle, $at))) {
        $out .= esc(mb_substr($text, $at, $found - $at)) . '<mark class="px-0">' . esc(mb_substr($text, $found, $length)) . '</mark>';
        $at   = $found + $length;
    }
    return $out . esc(mb_substr($text, $at));
};
$url = static fn (array $more = []): string => base_url('admin/search') . '?' . http_build_query(array_filter(
    $more + ['q' => $rawQuery, 'type' => $type, 'archived' => $archived ? '1' : null],
    static fn ($value) => null !== $value && '' !== $value
));
$counted = array_sum(array_column($results, 'total'));
$icons   = ['orders' => 'bi-receipt', 'customers' => 'bi-person', 'artifacts' => 'bi-box-seam', 'staff' => 'bi-person-badge', 'pages' => 'bi-window'];
?>
<?= $this->section('content') ?>
<div class="search-results">
    <?php if ($tooShort): ?>
        <div class="card">
            <div class="card-body py-5 text-center">
                <i class="bi bi-search fs-2 text-muted"></i>
                <p class="mt-3 mb-0"><?= lang('Search.page.too-short', [Search::MIN_LENGTH]) ?></p>
                <p class="small text-muted mb-0"><?= lang('Search.page.hint') ?></p>
            </div>
        </div>
    <?php else: ?>
        <p class="text-muted mb-3"><?= lang('Search.page.summary', [$counted]) ?>
            · <?= $archived ? lang('Search.page.archived-shown') : lang('Search.page.archived-hidden') ?></p>

        <?php if (null !== $exact): ?>
            <a href="<?= esc($exact['url'], 'attr') ?>" class="alert alert-primary d-flex align-items-center gap-2 text-decoration-none">
                <i class="bi bi-arrow-return-right"></i>
                <span><?= lang('Search.page.exact', [esc($labels[$exact['type']]), esc($exact['title'])]) ?></span>
            </a>
        <?php endif ?>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <ul class="nav nav-tabs flex-grow-1" role="tablist">
                <li class="nav-item">
                    <a class="nav-link<?= null === $type ? ' active' : '' ?>" <?= null === $type ? 'aria-current="page"' : '' ?>
                       href="<?= esc($url(['type' => null, 'page' => null]), 'attr') ?>"><?= lang('Search.type.all') ?>
                        <span class="badge text-bg-light border ms-1"><?= $counted ?></span></a>
                </li>
                <?php foreach ($results as $each => $result): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $each === $type ? ' active' : '' ?><?= 0 === $result['total'] && ! $result['failed'] ? ' text-muted' : '' ?>"
                           <?= $each === $type ? 'aria-current="page"' : '' ?>
                           href="<?= esc($url(['type' => $each, 'page' => null]), 'attr') ?>"><?= esc($labels[$each]) ?>
                            <span class="badge text-bg-light border ms-1"><?= $result['failed'] ? '!' : $result['total'] ?></span></a>
                    </li>
                <?php endforeach ?>
            </ul>
            <form method="get" action="<?= base_url('admin/search') ?>" class="form-check form-switch mb-0">
                <input type="hidden" name="q" value="<?= esc($rawQuery, 'attr') ?>">
                <?php if (null !== $type): ?><input type="hidden" name="type" value="<?= esc($type, 'attr') ?>"><?php endif ?>
                <input class="form-check-input" type="checkbox" role="switch" id="search-archived" name="archived" value="1"
                       <?= $archived ? 'checked' : '' ?> onchange="this.form.submit()">
                <label class="form-check-label" for="search-archived"><?= lang('Search.page.show-archived') ?></label>
            </form>
        </div>

        <?php $shown = null === $type ? $results : array_intersect_key($results, [$type => true]); ?>
        <?php if (0 === $counted && ! in_array(true, array_column($results, 'failed'), true)): ?>
            <div class="card">
                <div class="card-body py-5 text-center">
                    <p class="fw-semibold mb-1"><?= lang('Search.page.none', [esc($query)]) ?></p>
                    <p class="small text-muted mb-3"><?= $archived ? lang('Search.page.none-hint') : lang('Search.page.none-hint-archived') ?></p>
                    <a href="<?= base_url('admin/sales/new') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-plus"></i> <?= lang('Search.page.new-order') ?></a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($shown as $each => $result): ?>
                <?php if (0 === $result['total'] && ! $result['failed']) { continue; } ?>
                <div class="card mb-4" id="search-<?= esc($each, 'attr') ?>">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h2 class="h6 mb-0"><i class="bi <?= $icons[$each] ?> me-1"></i> <?= esc($labels[$each]) ?>
                            <span class="text-muted fw-normal"><?= $result['total'] ?></span></h2>
                        <?php if (null === $type && $result['total'] > count($result['items'])): ?>
                            <a href="<?= esc($url(['type' => $each, 'page' => null]), 'attr') ?>" class="small fw-semibold text-decoration-none">
                                <?= lang('Search.page.view-all', [$result['total']]) ?> <i class="bi bi-arrow-right"></i></a>
                        <?php endif ?>
                    </div>
                    <?php if ($result['failed']): ?>
                        <div class="card-body text-danger small">
                            <?= lang('Search.page.failed', [esc($labels[$each])]) ?>
                            <a href="<?= esc($url(), 'attr') ?>" class="ms-1"><?= lang('Search.page.retry') ?></a>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($result['items'] as $item): ?>
                                <a href="<?= esc($item['url'], 'attr') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-2">
                                    <span class="flex-grow-1 text-truncate">
                                        <span class="d-block fw-semibold text-truncate"><?= $mark($item['title']) ?></span>
                                        <?php if ('' !== $item['subtitle']): ?>
                                            <span class="d-block small text-muted text-truncate"><?= $mark($item['subtitle']) ?></span>
                                        <?php endif ?>
                                    </span>
                                    <?php if ('' !== $item['date']): ?>
                                        <span class="small text-muted text-nowrap d-none d-md-inline"><?= localTimeTag($item['date'], 'date') ?></span>
                                    <?php endif ?>
                                    <?php if ('' !== $item['meta']): ?>
                                        <span class="small fw-semibold text-nowrap"><?= esc($item['meta']) ?></span>
                                    <?php endif ?>
                                    <?php if ('' !== $item['status']): ?>
                                        <span class="badge <?= esc($item['status_class'], 'attr') ?>"><?= esc($item['status']) ?></span>
                                    <?php endif ?>
                                </a>
                            <?php endforeach ?>
                        </div>
                        <?php if (null !== $type && $result['total'] > Search::PAGE_LENGTH): ?>
                            <?php $last = (int) ceil($result['total'] / Search::PAGE_LENGTH); ?>
                            <div class="card-footer d-flex align-items-center justify-content-between small">
                                <span class="text-muted"><?= lang('Search.page.page-of', [$page, $last]) ?></span>
                                <span class="d-flex gap-2">
                                    <?php if ($page > 1): ?>
                                        <a class="btn btn-sm btn-outline-secondary" href="<?= esc($url(['page' => $page - 1]), 'attr') ?>"><?= lang('Search.page.previous') ?></a>
                                    <?php endif ?>
                                    <?php if ($page < $last): ?>
                                        <a class="btn btn-sm btn-outline-secondary" href="<?= esc($url(['page' => $page + 1]), 'attr') ?>"><?= lang('Search.page.next') ?></a>
                                    <?php endif ?>
                                </span>
                            </div>
                        <?php endif ?>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
        <?php endif ?>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
