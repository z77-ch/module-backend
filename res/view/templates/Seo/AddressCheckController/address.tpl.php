<?php
/**
 * Window «Adresse» (board SEO-3, 2a and 2b): ONE field, the target; the decision is the button. An address
 * that was decided before also offers «Entscheidung entfernen …».
 *
 * ⚠️ An imported address comes from an uploaded file: every value goes through `e()`.
 *
 * @var \Z77\Shared\Seo\KnownAddress $known
 * @var \Z77\Shared\Seo\AddressState $state
 * @var \Z77\Shared\Seo\AddressDecision|null $decision
 * @var string|null $target
 * @var string $token
 * @var string $origin
 */
use Z77\Module\Backend\Ui\Seo\AddressStateLabel,
    Z77\Shared\Seo\AddressPath;

$base  = '/backend/seo/address-check';
$key   = AddressPath::key($known->address);
$extra = '<button type="button" class="be-btn be-btn--danger" data-window-open="' . e($base . '/confirm-gone?row=' . $key) . '">404 …</button>';
if ($decision !== null) {
    $extra .= '<button type="button" class="be-btn be-btn--danger" data-window-open="' . e($base . '/confirm-remove?row=' . $key) . '">Entscheidung entfernen …</button>';
}
?>
<div class="be-list" data-window="seo-address" data-window-entity="<?= e('seoDecision:' . $key) ?>" data-window-title="<?= e(AddressPath::display($known->address)) ?>" data-window-width="40rem">
    <form method="post" action="<?= e($base . '/redirect') ?>" class="be-list__section" autocomplete="off" data-dirty="clean">
        <input type="hidden" name="_origin" value="<?= e($origin) ?>">
        <input type="hidden" name="_token" value="<?= e($token) ?>">
        <input type="hidden" name="row" value="<?= e($key) ?>">
        <?= $this->partial('partials/modalActions', ['submit' => 'Weiterleiten', 'extra' => $extra], 'Z77\Shared') ?>
        <div class="be-list__facts">
            <div><span class="be-list__cell--muted">Stand:</span> <span class="badge <?= e(AddressStateLabel::badge($state)) ?>"><?= e(AddressStateLabel::of($state)) ?></span></div>
            <?php if ($known->lastListed !== null): ?>
            <div><span class="be-list__cell--muted">Zuletzt in der Sitemap:</span> <?= e($known->lastListed->format('d.m.Y')) ?></div>
            <?php endif; ?>
            <?php if ($decision !== null): ?>
            <div><span class="be-list__cell--muted">Entschieden:</span> <?= e($decision->decidedBy . ' · ' . $decision->decidedAt->format('d.m.Y H:i')) ?></div>
            <?php endif; ?>
        </div>
        <div class="be-form__grid be-form__grid--single">
            <div class="be-form__field">
                <span class="be-form__label">Ziel</span>
                <?= $this->partial('Seo/AddressCheckController/_target', ['target' => $target]) ?>
            </div>
        </div>
    </form>
</div>
