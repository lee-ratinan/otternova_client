<?php
/**
 * Where a home delivery method delivers, in the create and edit panes of the shipping method form: anywhere in the
 * business's country, or only to the provinces ticked. scripts/shipping_method_form shows it for home delivery only,
 * shows the provinces only for "only these provinces", and filters them by the search box. The form submits
 * $scopeField (ShippingMethods::AREA_ANYWHERE or AREA_PROVINCES) and the ticked provinces as $field[].
 *
 * @var string                $scopeField   the radios' name
 * @var string                $field        the checkboxes' name, without []
 * @var string                $country      the business's country, as it reads
 * @var array<string, string> $subdivisions subdivision code => name, the business's country's
 * @var list<string>          $selected     the provinces saved
 * @var string                $anywhere     the value of "anywhere in the country"
 * @var string                $provinces    the value of "only these provinces"
 */
$limited = [] !== $selected;
?>
<div data-areas-editor>
    <div class="row mb-2 mt-4">
        <div class="col-sm-8 offset-sm-4"><h6 class="text-uppercase text-muted mb-0"><?= esc(lang('ShippingMethods.heading.area')) ?></h6></div>
    </div>
    <div class="row mb-3" style="--bs-gutter-y: 0;">
        <label class="col-sm-4 text-sm-end col-form-label fw-bold"><?= esc(lang('ShippingMethods.fields.delivery_area')) ?></label>
        <div class="col-sm-8">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="<?= esc($scopeField, 'attr') ?>" id="area-scope-anywhere" value="<?= esc($anywhere, 'attr') ?>"<?= $limited ? '' : ' checked' ?>>
                <label class="form-check-label" for="area-scope-anywhere"><?= esc(lang('ShippingMethods.area.anywhere', [$country])) ?></label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="<?= esc($scopeField, 'attr') ?>" id="area-scope-provinces" value="<?= esc($provinces, 'attr') ?>"<?= $limited ? ' checked' : '' ?>>
                <label class="form-check-label" for="area-scope-provinces"><?= esc(lang('ShippingMethods.area.provinces')) ?></label>
            </div>
            <div class="form-text"><?= esc(lang('ShippingMethods.help.delivery-area')) ?></div>

            <div class="mt-2" data-areas-list<?= $limited ? '' : ' hidden' ?>>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <input type="search" class="form-control form-control-sm w-auto flex-grow-1" placeholder="<?= esc(lang('ShippingMethods.area.search'), 'attr') ?>"
                           aria-label="<?= esc(lang('ShippingMethods.area.search'), 'attr') ?>" data-areas-search>
                    <span class="form-text m-0" data-areas-count></span>
                </div>
                <div class="border rounded p-2 overflow-auto" style="max-height: 16rem">
                    <?php foreach ($subdivisions as $code => $name): ?>
                        <div class="form-check" data-area-item data-search="<?= esc(mb_strtolower($name . ' ' . $code), 'attr') ?>">
                            <input class="form-check-input" type="checkbox" name="<?= esc($field, 'attr') ?>[]" id="area-<?= esc($code, 'attr') ?>"
                                   value="<?= esc($code, 'attr') ?>"<?= in_array($code, $selected, true) ? ' checked' : '' ?>>
                            <label class="form-check-label" for="area-<?= esc($code, 'attr') ?>"><?= esc($name) ?></label>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</div>
