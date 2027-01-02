<?php
/**
 * The confirm behind «Entscheidung entfernen …» (board SEO-3, 4c).
 *
 * @var \Z77\Shared\Seo\KnownAddress $known
 * @var string $token
 * @var string $origin
 */
use Z77\Shared\Seo\AddressPath;
?>
<div class="be-list" data-window="seo-address-remove" data-window-title="Entscheidung entfernen" data-window-width="32rem">
    <form method="post" action="/backend/seo/address-check/remove" class="be-list__section" autocomplete="off">
        <input type="hidden" name="_origin" value="<?= e($origin) ?>">
        <input type="hidden" name="_token" value="<?= e($token) ?>">
        <input type="hidden" name="row" value="<?= e(AddressPath::key($known->address)) ?>">
        <p>Entscheidung für «<?= e(AddressPath::display($known->address)) ?>» entfernen? Die Adresse antwortet wieder mit 404 und steht nach dem nächsten Check unter «Abweichungen».</p>
        <?= $this->partial('partials/modalActions', ['submit' => 'Entfernen', 'kind' => 'danger', 'end' => true], 'Z77\Shared') ?>
    </form>
</div>
