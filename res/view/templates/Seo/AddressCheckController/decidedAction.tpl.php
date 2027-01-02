<?php
/**
 * Webseiten › SEO › Check, tab «Entschieden» (board SEO-3), a standard list over
 * {@see \Z77\Module\Backend\Ui\Seo\DecidedListing}. The pencil opens the window «Adresse».
 *
 * ⚠️ An imported address comes from an uploaded file: every value goes through `e()`.
 *
 * @var list<\Z77\Module\Backend\Ui\Seo\DecidedRow> $rows  the decisions of this page
 * @var \Z77\Shared\Listing\ListDefinition $definition
 * @var \Z77\Shared\Listing\ListState $state
 * @var \Z77\Shared\Paging\Paging $paging
 */
use Z77\Shared\Seo\AddressPath;

$listUrl = '/backend/seo/address-check/decided';
?>
<div class="be-list" data-fetch-region="<?= e($definition->region()) ?>">
    <div class="be-list__section" role="region" aria-label="Entschieden">
        <div class="be-list__section-header">
            <?= $this->partial('partials/listColumns', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
            <?= $this->partial('partials/listReset', ['state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
            <span class="be-list__section-badge" title="Entschieden"><?= $paging->total ?></span>
        </div>

        <?= $this->partial('partials/listFind', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>

        <div class="be-list__frame">
            <div class="be-list__table be-list__table--drop" style="<?= e($definition->style()) ?>">
                <?= $this->partial('partials/listHead', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
                <?php foreach ($rows as $row): ?>
                <?php $address = AddressPath::display($row->address); ?>
                <div class="be-list__item">
                    <div class="be-list__row">
                        <?= $this->partial('Seo/AddressCheckController/_open', ['address' => $row->address]) ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_address')) ?>" data-field="address" title="<?= e($address) ?>"><?= e($address) ?></label>
                        <?php if ($definition->shows('f_decision')): ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_decision')) ?>" data-field="decision"><span class="badge <?= $row->decision->target === null ? 'badge--cancelled' : 'badge--success' ?>"><?= e($row->label()) ?></span></label>
                        <?php endif; ?>
                        <?php if ($definition->shows('f_target')): ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_target')) ?>" data-priority="2" data-field="target" title="<?= e($row->target()) ?>"><?= e($row->target()) ?></label>
                        <?php endif; ?>
                        <?php if ($definition->shows('f_by')): ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_by')) ?>" data-priority="3" data-field="by"><?= e($row->decision->decidedBy) ?></label>
                        <?php endif; ?>
                        <?php if ($definition->shows('at')): ?>
                        <span class="be-list__cell" data-priority="3" data-field="at"><?= e($row->decision->decidedAt->format('d.m.Y H:i')) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if ($rows === []): ?>
        <p class="be-list__empty"><?= $state->isActive() ? 'Keine Adresse gefunden.' : 'Noch nichts entschieden.' ?></p>
        <?php endif; ?>
        <?= $this->partial('partials/pager', [
            'paging'      => $paging,
            'pageLink'    => static fn(int $p): string => $listUrl . '?' . $state->query(['page' => $p]),
            'unit'        => 'Adressen',
            'regionLinks' => true,
        ], 'Z77\Shared') ?>
    </div>
</div>
