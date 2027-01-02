<?php
/**
 * What an uploaded sitemap holds (board SEO-2, 3b): whose addresses it names, new, already in the stock, refused — and the
 * refused addresses with their reason. Nothing is written yet.
 *
 * ⚠️ The host and the refused addresses are a stranger's text: `e()`.
 *
 * @var string $notice  '' or why the file was read again
 * @var string $host  of the file's addresses; '' = none could be read
 * @var int $new
 * @var int $known
 * @var list<array{address: string, reason: string}> $refused  {@see \Z77\Shared\Seo\StockImport}
 */
use Z77\Shared\Seo\StockImport;

$reasons = [StockImport::ACCESS => 'mit Anmeldung oder Port', StockImport::QUERY => 'mit Abfrage', StockImport::INVALID => 'ungültige Zeichen'];
$shown   = 100;
?>
<?php if ($notice !== ''): ?>
<div class="be-modal__alert be-modal__alert--error" role="status"><?= e($notice) ?></div>
<?php endif; ?>
<div class="be-list__facts" role="status">
    <?php if ($host !== ''): ?><div><?= $new + $known ?> <?= $new + $known === 1 ? 'Adresse' : 'Adressen' ?> von <strong><?= e($host) ?></strong></div><?php endif; ?>
    <div><span class="be-list__cell--muted">Neu:</span> <?= $new ?></div>
    <div><span class="be-list__cell--muted">Schon im Bestand:</span> <?= $known ?></div>
    <div><span class="be-list__cell--muted">Abgelehnt:</span> <?= count($refused) ?></div>
</div>
<?php if ($refused !== []): ?>
<div class="be-list__frame">
    <div class="be-list__table" style="--be-list-cols: minmax(10rem, 1fr) 14rem">
        <div class="be-list__head">
            <span class="be-list__col">Abgelehnte Adresse</span>
            <span class="be-list__col">Grund</span>
        </div>
        <?php foreach (array_slice($refused, 0, $shown) as $row): ?>
        <div class="be-list__item">
            <div class="be-list__row">
                <span class="be-list__cell" title="<?= e($row['address']) ?>"><?= e($row['address']) ?></span>
                <span class="be-list__cell"><?= e($reasons[$row['reason']]) ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php if (count($refused) > $shown): ?>
<p class="be-form__hint">… und <?= count($refused) - $shown ?> weitere</p>
<?php endif; ?>
<?php endif; ?>
