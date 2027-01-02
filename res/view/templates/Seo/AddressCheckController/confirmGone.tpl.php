<?php
/**
 * The confirm behind «404 …» (board SEO-3, 4a and 4b), for one address or the ticked ones.
 *
 * @var list<\Z77\Shared\Seo\KnownAddress> $known  never empty
 * @var string $token
 * @var string $origin
 */
use Z77\Shared\Seo\AddressPath;

$question = count($known) === 1
    ? '«' . AddressPath::display($known[0]->address) . '» auf 404 setzen? Die Adresse geht aus «Abweichungen» weg und steht unter «Entschieden».'
    : count($known) . ' Adressen auf 404 setzen? Sie gehen aus «Abweichungen» weg und stehen unter «Entschieden».';
?>
<div class="be-list" data-window="seo-address-gone" data-window-title="404" data-window-width="32rem">
    <form method="post" action="/backend/seo/address-check/gone" class="be-list__section" autocomplete="off">
        <input type="hidden" name="_origin" value="<?= e($origin) ?>">
        <input type="hidden" name="_token" value="<?= e($token) ?>">
        <?php foreach ($known as $one): ?>
        <input type="hidden" name="row[]" value="<?= e(AddressPath::key($one->address)) ?>">
        <?php endforeach; ?>
        <p><?= e($question) ?></p>
        <?= $this->partial('partials/modalActions', ['submit' => '404 setzen', 'kind' => 'danger', 'end' => true], 'Z77\Shared') ?>
    </form>
</div>
