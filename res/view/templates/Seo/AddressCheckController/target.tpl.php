<?php
/**
 * Window «Ziel wählen» (board SEO-3, 2c), the shared picker over {@see \Z77\Shared\Seo\RedirectTargets}.
 *
 * @var \Z77\Shared\Listing\ListPicker $picker  rows: \Z77\Shared\Seo\ListedAddress
 * @var \Z77\Shared\Listing\ListDefinition $definition
 * @var string $action
 * @var string $origin
 */
use Z77\Shared\Seo\AddressPath,
    Z77\Shared\Seo\ListedAddress;
?>
<?= $this->partial('partials/listPicker', [
    'picker'     => $picker,
    'definition' => $definition,
    'action'     => $action,
    'keep'       => ['_origin' => $origin],
    'window'     => ['mask' => 'seo-target', 'title' => 'Ziel wählen', 'width' => '56rem'],
    'title'      => 'Adressen der Sitemap',
    'unit'       => 'Adressen',
    'empty'      => $picker->isSearched() ? 'Keine Adresse gefunden.' : 'Keine Adresse in der Sitemap.',
    'field'      => 'target',
    'row'        => static fn(ListedAddress $row): array => [
        'value' => $row->address,
        'label' => AddressPath::display($row->address),
        'cells' => [[e(AddressPath::display($row->address))], [e($row->language)], [e($row->source)]],
    ],
], 'Z77\Shared') ?>
