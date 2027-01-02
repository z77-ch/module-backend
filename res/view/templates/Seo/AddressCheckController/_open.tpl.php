<?php
/**
 * The pencil of a row on both tabs: opens the window «Adresse».
 *
 * @var string $address
 */
use Z77\Shared\Seo\AddressPath;

$url = '/backend/seo/address-check/address?row=' . AddressPath::key($address);
?>
<a class="be-list__cell be-list__state be-list__state--editable" href="#" data-window-open="<?= e($url) ?>" aria-label="<?= e(AddressPath::display($address) . ' öffnen') ?>" title="Öffnen"><svg class="be-icon" width="14" height="14" aria-hidden="true"><use href="#icon-edit"/></svg></a>
