<?php
/**
 * Webseiten › SEO › Check, the toolbar (board SEO-3): the tabs, the filter of «Abweichungen», when THIS
 * release was checked, «Vorschau-Stand» on a release door that is not live. «Hilfe» is written by the
 * shell at the right end (HELP-003). On a phone the tabs stand first, the rest wraps.
 *
 * @var string $tab                                  `list` | `decided`
 * @var \Z77\Shared\Seo\CheckResult|null $result     null = never checked
 * @var bool $isLive                                 {@see \Z77\Shared\Site\LiveDoor}
 * @var \Z77\Shared\Listing\ListState $state
 */
use Z77\Module\Backend\Ui\Seo\DeviationListing;

$tabs = ['list' => 'Abweichungen', 'decided' => 'Entschieden'];
?>
<div class="be-toolbar be-toolbar--wrap">
    <nav class="be-viewtabs" aria-label="Check">
        <?php foreach ($tabs as $key => $label): ?>
        <a class="be-viewtabs__tab<?= $key === $tab ? ' is-active' : '' ?>" href="/backend/seo/address-check/<?= e($key) ?>"<?= $key === $tab ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <?php if ($tab === 'list'): ?>
    <?= $this->partial('partials/listFilter', ['state' => $state, 'key' => 'show', 'label' => 'Stand', 'options' => DeviationListing::FILTER, 'action' => '/backend/seo/address-check/list'], 'Z77\Shared') ?>
    <?php endif; ?>
    <?php if ($result === null): ?>
    <span class="be-shell-status"><span class="be-shell-status__dot" aria-hidden="true"></span><span class="be-shell-status__text">Noch nie geprüft</span></span>
    <?php else: ?>
    <span class="be-shell-status be-shell-status--ok"><span class="be-shell-status__dot" aria-hidden="true"></span><span class="be-shell-status__text">Geprüft <?= e($result->checkedAt->format('d.m.Y H:i')) ?></span></span>
    <?php endif; ?>
    <?php if (!$isLive): ?>
    <span class="be-shell-status"><span class="be-shell-status__dot" aria-hidden="true"></span><span class="be-shell-status__text">Vorschau-Stand</span></span>
    <?php endif; ?>
</div>
