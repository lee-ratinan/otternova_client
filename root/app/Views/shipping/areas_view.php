<?php
/**
 * Where a home delivery method delivers, in the view pane of its form, read only
 *
 * @var string       $country the business's country, as it reads
 * @var list<string> $names   the provinces' names; none = anywhere in the country
 */
?>
<div class="row mb-2 mt-4">
    <div class="col-sm-8 offset-sm-4"><h6 class="text-uppercase text-muted mb-0"><?= esc(lang('ShippingMethods.heading.area')) ?></h6></div>
</div>
<div class="row mb-3" style="--bs-gutter-y: 0;">
    <div class="col-sm-4 text-sm-end fw-bold"><?= esc(lang('ShippingMethods.fields.delivery_area')) ?></div>
    <div class="col-sm-8">
        <?php if ([] === $names): ?>
            <?= esc(lang('ShippingMethods.area.anywhere', [$country])) ?>
        <?php else: ?>
            <p class="mb-1"><?= esc(lang('ShippingMethods.area.only-count', [count($names)])) ?></p>
            <ul class="mb-0 ps-3">
                <?php foreach ($names as $name): ?>
                    <li><?= esc($name) ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
</div>
