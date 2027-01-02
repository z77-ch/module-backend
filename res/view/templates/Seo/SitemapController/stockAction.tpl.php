<?php
/**
 * Webseiten › SEO › Sitemap, tab «Bestand» (board SEO-2): every address ever published or imported, as
 * a standard list over {@see \Z77\Module\Backend\Ui\Seo\StockListing}. Read only, no leading cell;
 * nothing ever leaves it, so there is no delete. «Importieren …» stands in the toolbar.
 *
 * ⚠️ An imported address comes from an uploaded file: every value goes through `e()`.
 *
 * @var list<\Z77\Shared\Seo\KnownAddress> $rows  the addresses of this page
 * @var \Closure(string): \Z77\Shared\Seo\AddressState $states  what the last check says
 * @var \Z77\Shared\Listing\ListDefinition $definition
 * @var \Z77\Shared\Listing\ListState $state
 * @var \Z77\Shared\Paging\Paging $paging
 */
use Z77\Module\Backend\Ui\Seo\AddressStateLabel,
    Z77\Module\Backend\Ui\Seo\StockListing,
    Z77\Shared\Seo\AddressPath;

$listUrl = '/backend/seo/sitemap/stock';
?>
<div class="be-list" data-fetch-region="<?= e($definition->region()) ?>">
    <div class="be-list__section" role="region" aria-label="Bestand">
        <div class="be-list__section-header">
            <?= $this->partial('partials/listColumns', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
            <?= $this->partial('partials/listReset', ['state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
            <span class="be-list__section-badge" title="Bestand"><?= $paging->total ?></span>
        </div>

        <?= $this->partial('partials/listFind', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>

        <div class="be-list__frame">
            <div class="be-list__table be-list__table--drop" style="<?= e($definition->style()) ?>">
                <?= $this->partial('partials/listHead', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
                <?php foreach ($rows as $row): ?>
                <?php $address = AddressPath::display($row->address); ?>
                <div class="be-list__item">
                    <div class="be-list__row">
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_address')) ?>" data-field="address" title="<?= e($address) ?>"><?= e($address) ?></label>
                        <?php if ($definition->shows('f_origin')): ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_origin')) ?>" data-priority="3" data-field="origin"><?= e(StockListing::originLabel($row)) ?></label>
                        <?php endif; ?>
                        <?php if ($definition->shows('first')): ?>
                        <span class="be-list__cell" data-priority="3" data-field="first"><?= e($row->firstSeen->format('d.m.Y')) ?></span>
                        <?php endif; ?>
                        <?php if ($definition->shows('last')): ?>
                        <span class="be-list__cell" data-priority="3" data-field="last"><?= e($row->lastListed?->format('d.m.Y') ?? '') ?></span>
                        <?php endif; ?>
                        <?php if ($definition->shows('f_state')): ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_state')) ?>" data-field="state"><span class="badge <?= e(AddressStateLabel::badge($states($row->address))) ?>"><?= e(AddressStateLabel::of($states($row->address))) ?></span></label>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if ($rows === []): ?>
        <p class="be-list__empty"><?= $state->query() !== '' ? 'Keine Adresse gefunden.' : 'Noch keine Adressen.' ?></p>
        <?php endif; ?>
        <?= $this->partial('partials/pager', [
            'paging'      => $paging,
            'pageLink'    => static fn(int $p): string => $listUrl . '?' . $state->query(['page' => $p]),
            'unit'        => 'Adressen',
            'regionLinks' => true,
        ], 'Z77\Shared') ?>
    </div>
</div>
