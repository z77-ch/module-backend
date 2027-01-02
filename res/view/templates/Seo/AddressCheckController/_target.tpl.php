<?php
/**
 * The field «Ziel» of the window «Adresse» (board SEO-3, 2a): the chosen page as text, its address in the
 * hidden `target`, «Ziel wechseln» opens the list. The choice replaces this whole element.
 *
 * @var string|null $target  an address of {@see \Z77\Shared\Seo\RedirectTargets}; null = none to propose
 */
use Z77\Shared\Seo\AddressPath;
?>
<span id="seo-address-target" class="be-customer">
    <input type="hidden" name="target" value="<?= e($target ?? '') ?>">
    <span class="be-customer__who">
        <?php if ($target !== null): ?>
        <strong class="be-customer__name"><?= e(AddressPath::display($target)) ?></strong>
        <?php else: ?>
        <span class="be-customer__none">– kein Ziel gewählt –</span>
        <?php endif; ?>
    </span>
    <a class="be-customer__change" href="#" data-window-open="/backend/seo/address-check/target"><?= $target !== null ? 'Ziel wechseln' : 'Ziel wählen …' ?></a>
</span>
