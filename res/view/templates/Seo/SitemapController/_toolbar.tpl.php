<?php
/**
 * Webseiten › SEO › Sitemap, the toolbar (board SEO-2): the tabs, when THIS release published its
 * sitemap, «Vorschau-Stand» on a release door that is not live, and the tool of the tab. «Hilfe» is
 * written by the shell at the right end (HELP-003). On a phone the tabs stand first, the rest wraps.
 *
 * @var string $tab                                    `list` | `stock`
 * @var \Z77\Shared\Seo\SitemapSnapshot|null $snapshot what this release published; null = nothing yet
 * @var bool $isLive                                   {@see \Z77\Shared\Site\LiveDoor}
 */
$tabs = ['list' => 'Sitemap', 'stock' => 'Bestand'];
?>
<div class="be-toolbar be-toolbar--wrap">
    <nav class="be-viewtabs" aria-label="Sitemap">
        <?php foreach ($tabs as $key => $label): ?>
        <a class="be-viewtabs__tab<?= $key === $tab ? ' is-active' : '' ?>" href="/backend/seo/sitemap/<?= e($key) ?>"<?= $key === $tab ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <?php if ($snapshot === null): ?>
    <span class="be-shell-status"><span class="be-shell-status__dot" aria-hidden="true"></span><span class="be-shell-status__text">Noch nie erstellt</span></span>
    <?php else: ?>
    <span class="be-shell-status be-shell-status--ok"><span class="be-shell-status__dot" aria-hidden="true"></span><span class="be-shell-status__text">Erstellt <?= e($snapshot->publishedAt->format('d.m.Y H:i')) ?> von <?= e($snapshot->publishedBy) ?></span></span>
    <?php endif; ?>
    <?php if (!$isLive): ?>
    <span class="be-shell-status"><span class="be-shell-status__dot" aria-hidden="true"></span><span class="be-shell-status__text">Vorschau-Stand</span></span>
    <?php endif; ?>
    <?php if ($tab === 'stock'): ?>
    <button type="button" class="be-btn be-btn--ghost" data-window-open="/backend/seo/sitemap/import">Importieren …</button>
    <?php else: ?>
    <a class="be-btn be-btn--ghost" href="/sitemap.xml" target="_blank" rel="noopener">sitemap.xml öffnen</a>
    <?php endif; ?>
</div>
