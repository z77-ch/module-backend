<?php
/**
 * Help for «SEO › Sitemap», tab «Bestand» (ADR-048, HELP-003, SEO-AREA-001): what the stock is, how an
 * address gets in, that none leaves, and a section per column. Also the KI-Assistent's knowledge.
 */
?>
<h3>Bestand</h3>
<p>Der <strong>Bestand</strong> enthält jede Adresse, die deine Webseite je in ihrer Sitemap hatte. Verschwindet eine Seite, bleibt ihre Adresse hier stehen. So geht kein alter Link vergessen.</p>
<ul>
    <li>Neue Adressen kommen dazu, wenn du auf der veröffentlichten Webseite <strong>Sitemap erstellen</strong> drückst.</li>
    <li><strong>Importieren …</strong> (oben) übernimmt die Adressen einer alten Webseite aus ihrer <code>sitemap.xml</code>.</li>
    <li>Gelöscht wird hier nichts, auch nicht von Hand.</li>
</ul>
<h4>Vorschau-Stand</h4>
<p>Steht oben «Vorschau-Stand», kommen beim Erstellen der Sitemap keine Adressen in den Bestand, denn sie waren noch nie öffentlich. Importieren geht trotzdem: Der Bestand ist für die Vorschau und die veröffentlichte Webseite derselbe.</p>
<section data-help-field="f_address">
<h3>Adresse</h3>
<p>Die Adresse ohne den Namen der Webseite. Jede Sprache einer Seite hat ihre eigene. Suche: ein Teil der Adresse.</p>
</section>
<section data-help-field="f_origin">
<h3>Herkunft</h3>
<p>Wie die Adresse zuerst in den Bestand kam: <strong>Sitemap</strong> (von dieser Webseite veröffentlicht) oder <strong>Import</strong>.</p>
</section>
<section data-help-field="first">
<h3>Erstmals</h3>
<p>Seit wann die Adresse im Bestand ist.</p>
</section>
<section data-help-field="last">
<h3>Zuletzt in der Sitemap</h3>
<p>Wann die Adresse zum letzten Mal veröffentlicht wurde. Leer, wenn diese Webseite sie nie veröffentlicht hat.</p>
</section>
<section data-help-field="f_state">
<h3>Stand</h3>
<p>Was der letzte Check gefunden hat:</p>
<ul>
    <li><strong>in der Sitemap</strong>: Die Seite gibt es.</li>
    <li><strong>erreichbar</strong>: Die Seite gibt es, sie steht aber nicht in der Sitemap.</li>
    <li><strong>fehlt</strong>: Die Seite gibt es nicht mehr, und niemand hat entschieden, was geschehen soll.</li>
    <li><strong>weitergeleitet</strong>: Wer die Adresse aufruft, kommt auf eine andere Seite.</li>
    <li><strong>Ziel fehlt</strong>: Die Adresse wird weitergeleitet, aber das Ziel gibt es nicht mehr.</li>
    <li><strong>404</strong>: Die Adresse bleibt weg, das ist so entschieden.</li>
    <li><strong>wieder vorhanden</strong>: Es gibt einen Entscheid, aber die Seite ist zurück.</li>
    <li><strong>nicht geprüft</strong>: Die Adresse kam nach dem letzten Check dazu.</li>
</ul>
<p>Entschieden wird unter SEO › Check.</p>
</section>
