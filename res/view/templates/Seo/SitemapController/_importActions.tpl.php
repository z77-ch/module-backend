<?php
/**
 * Action row of the window «Bestand importieren»: «Prüfen», and once a file was read «Importieren».
 *
 * @var string $fingerprint  of the file that was read; '' = none yet. Only that file is written.
 */
?>
<?php if ($fingerprint !== ''): ?><input type="hidden" name="_fingerprint" value="<?= e($fingerprint) ?>"><?php endif; ?>
<?= $this->partial('partials/modalActions', $fingerprint === ''
    ? ['submit' => 'Prüfen', 'submitAttrs' => ['name' => 'op', 'value' => 'check']]
    : ['submit' => 'Importieren', 'submitAttrs' => ['name' => 'op', 'value' => 'import']], 'Z77\Shared') ?>
