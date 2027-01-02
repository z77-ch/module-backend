<?php
/**
 * Window «Bestand importieren» (board SEO-2, 3a): ONE field, the old `sitemap.xml`. «Prüfen» answers
 * what the file holds (`_importRead`) and turns the action row into «Importieren» (`_importActions`);
 * both are swapped in place, so the chosen file stays in its field and travels again.
 *
 * @var \Z77\Shared\Upload\UploadPolicy $policy
 */
?>
<div class="be-list" data-window="seo-stock-import" data-window-title="Bestand importieren" data-window-width="40rem">
    <form method="post" action="/backend/seo/sitemap/import-run" enctype="multipart/form-data" class="be-list__section" id="seo-stock-import" autocomplete="off" novalidate data-dirty="clean">
        <div id="seo-stock-import-actions"><?= $this->partial('Seo/SitemapController/_importActions', ['fingerprint' => '']) ?></div>
        <div class="be-form__field be-form__field--full">
            <label for="seo-stock-import-file">Sitemap-Datei</label>
            <?= $this->partial('partials/uploadField', ['policy' => $policy, 'id' => 'seo-stock-import-file'], 'Z77\Shared') ?>
            <small class="be-form__field-error" id="seo-stock-import-error" role="alert"></small>
        </div>
        <div id="seo-stock-import-read"></div>
    </form>
</div>
