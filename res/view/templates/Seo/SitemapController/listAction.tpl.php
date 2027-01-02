<?php
/**
 * Webseiten › SEO › Sitemap, tab «Sitemap» (board SEO-2): what this release has published, as a
 * standard list over {@see \Z77\Module\Backend\Ui\Seo\SitemapListing}. Read only, no leading cell;
 * with view tabs the list has no title (backend-screen.md §4).
 *
 * ⚠️ Addresses and source labels come from modules and projects: every value goes through `e()`.
 *
 * @var list<\Z77\Shared\Seo\ListedAddress> $rows  the addresses of this page
 * @var array<string, mixed>|null $checkStep       the step box «Check» when addresses need a decision
 * @var list<string> $notes                        how the site differs from the published sitemap
 * @var \Z77\Shared\Listing\ListDefinition $definition
 * @var \Z77\Shared\Listing\ListState $state
 * @var \Z77\Shared\Paging\Paging $paging
 */
use Z77\Shared\Seo\AddressPath;

$listUrl = '/backend/seo/sitemap/list';
?>
<div class="be-list" data-fetch-region="<?= e($definition->region()) ?>">
    <div class="be-list__section" role="region" aria-label="Sitemap">
        <?php if ($checkStep !== null): ?>
        <?= $this->partial('partials/listStep', $checkStep, 'Z77\Shared') ?>
        <?php endif; ?>
        <div class="be-list__section-header">
            <?= $this->partial('partials/listColumns', ['definition' => $definition, 'state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
            <?= $this->partial('partials/listReset', ['state' => $state, 'action' => $listUrl], 'Z77\Shared') ?>
            <?php foreach ($notes as $note): ?>
            <span class="be-list__cell--muted"><?= e($note) ?></span>
            <?php endforeach; ?>
            <span class="be-list__section-badge" title="Sitemap"><?= $paging->total ?></span>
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
                        <?php if ($definition->shows('f_language')): ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_language')) ?>" data-field="language"><?= e($row->language) ?></label>
                        <?php endif; ?>
                        <?php if ($definition->shows('f_source')): ?>
                        <label class="be-list__cell" for="<?= e($definition->inputId('f_source')) ?>" data-priority="2" data-field="source"><?= e($row->source) ?></label>
                        <?php endif; ?>
                        <?php if ($definition->shows('changed')): ?>
                        <span class="be-list__cell" data-priority="2" data-field="changed"><?= e($row->lastModified?->format('d.m.Y') ?? '') ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if ($rows === []): ?>
        <p class="be-list__empty"><?= $state->query() !== '' ? 'Keine Adresse gefunden.' : 'Noch keine Sitemap.' ?></p>
        <?php endif; ?>
        <?= $this->partial('partials/pager', [
            'paging'      => $paging,
            'pageLink'    => static fn(int $p): string => $listUrl . '?' . $state->query(['page' => $p]),
            'unit'        => 'Adressen',
            'regionLinks' => true,
        ], 'Z77\Shared') ?>
    </div>
</div>
