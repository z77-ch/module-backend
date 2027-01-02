<?php
/**
 * Webseiten › SEO › Check, tab «Abweichungen» (board SEO-3), a standard list over
 * {@see \Z77\Module\Backend\Ui\Seo\DeviationListing}. It opens on what needs a decision; the filter
 * «Alle» adds the hints. A row that needs a decision can be ticked: «Vorschlag übernehmen» posts the ticked
 * ones (the token travels with that button, so it never stands in an address), «404 …» opens the confirm.
 * A page that answers has no action; one that came back only its window.
 *
 * ⚠️ An imported address comes from an uploaded file: every value goes through `e()`.
 *
 * @var list<\Z77\Module\Backend\Ui\Seo\DeviationRow> $rows  the addresses of this page
 * @var \Z77\Shared\Seo\CheckResult|null $result
 * @var \Z77\Shared\Listing\ListDefinition $definition
 * @var \Z77\Shared\Listing\ListState $state
 * @var \Z77\Shared\Paging\Paging $paging
 */
use Z77\Module\Backend\Ui\Seo\AddressStateLabel,
    Z77\Module\Backend\Ui\Seo\DeviationListing,
    Z77\Shared\Seo\AddressPath,
    Z77\Shared\Seo\AddressState;

$select   = DeviationListing::SELECTION;
$base     = '/backend/seo/address-check';
$listUrl  = $base . '/list';
$searched = $state->value('f_address') !== '' || $state->value('f_state') !== '';
?>
<div class="be-list" data-fetch-region="<?= e($definition->region()) ?>">
    <div class="be-list__section" role="region" aria-label="Abweichungen">
        <div class="be-list__section-header">
            <?= $this->partial('partials/listColumns', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
            <?= $this->partial('partials/listReset', ['state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
            <span class="be-list__section-badge" title="Abweichungen"><?= $paging->total ?></span>
        </div>

        <?= $this->partial('partials/listFind', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>

        <?php if (array_filter($rows, static fn($row): bool => $row->state->needsDecision()) !== []): ?>
        <form id="<?= e($select) ?>" method="get" action="<?= e($base . '/confirm-gone') ?>" data-window-form></form>
        <div class="z77-form-actions">
            <button type="submit" form="<?= e($select) ?>" formmethod="post" formaction="<?= e($base . '/accept?' . $state->query([])) ?>" name="csrf_token" value="<?= e($csrfToken) ?>" class="be-btn be-btn--confirm be-btn--sm">
                <svg class="be-icon" width="14" height="14" aria-hidden="true"><use href="#icon-check"/></svg>
                <span class="be-btn__label">Vorschlag übernehmen</span>
            </button>
            <button type="submit" form="<?= e($select) ?>" class="be-btn be-btn--danger be-btn--sm">404 …</button>
        </div>
        <?php endif; ?>
        <div class="be-list__frame">
            <div class="be-list__table be-list__table--drop" style="<?= e($definition->style()) ?>">
                <?= $this->partial('partials/listHead', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
                <?php foreach ($rows as $row): ?>
                <?php $address = AddressPath::display($row->address); ?>
                <div class="be-list__item">
                    <div class="be-list__row">
                        <span class="be-list__cell"><?php if ($row->state->needsDecision()): ?><label class="be-choice"><input type="checkbox" class="be-choice__input" name="row[]" form="<?= e($select) ?>" value="<?= e(AddressPath::key($row->address)) ?>" aria-label="<?= e($address) ?> auswählen"></label><?php endif; ?></span>
                        <?php if ($row->state === AddressState::Served): ?>
                        <span class="be-list__cell"></span>
                        <?php else: ?>
                        <?= $this->partial('Seo/AddressCheckController/_open', ['address' => $row->address]) ?>
                        <?php endif; ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_address')) ?>" data-field="address" title="<?= e($address) ?>"><?= e($address) ?></label>
                        <?php if ($definition->shows('f_state')): ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_state')) ?>" data-field="state"><span class="badge <?= e(AddressStateLabel::badge($row->state)) ?>"><?= e(AddressStateLabel::asDeviation($row->state)) ?></span></label>
                        <?php endif; ?>
                        <?php if ($definition->shows('last')): ?>
                        <span class="be-list__cell" data-priority="2" data-field="last"><?= e($row->lastListed?->format('d.m.Y') ?? '') ?></span>
                        <?php endif; ?>
                        <?php if ($definition->shows('proposal')): ?>
                        <span class="be-list__cell" data-priority="2" data-field="proposal"><?= e($row->proposal === null ? '' : AddressPath::display($row->proposal)) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if ($rows === []): ?>
        <p class="be-list__empty"><?= $searched ? 'Keine Adresse gefunden.' : ($result === null ? 'Noch nie geprüft.' : ($state->extra('show') === 'open' ? 'Nichts zu entscheiden.' : 'Keine Abweichungen.')) ?></p>
        <?php endif; ?>
        <?= $this->partial('partials/pager', [
            'paging'      => $paging,
            'pageLink'    => static fn(int $p): string => $listUrl . '?' . $state->query(['page' => $p]),
            'unit'        => 'Adressen',
            'regionLinks' => true,
        ], 'Z77\Shared') ?>
    </div>
</div>
