<?php /* Help for the window «Bestand importieren» (ADR-048, SEO-AREA-001 §5.1). Also the KI-Assistent's knowledge. */ ?>
<h3>Bestand importieren</h3>
<p>Übernimmt die Adressen einer alten Webseite, damit du für jede entscheiden kannst, wohin sie führt. Am besten machst du das, bevor die neue Webseite die alte ablöst.</p>
<ol>
    <li>Die Datei <code>sitemap.xml</code> der alten Webseite im Browser öffnen und speichern.</li>
    <li>Hier auswählen und <strong>Prüfen</strong> drücken. Du siehst, von welcher Webseite die Adressen stammen und wie viele neu sind. Übernommen ist noch nichts.</li>
    <li>Stimmt die Webseite, <strong>Importieren</strong> drücken.</li>
</ol>
<p>Importierte Adressen bleiben für immer im Bestand.</p>
<section data-help-field="file">
<h3>Sitemap-Datei</h3>
<p>Eine Datei mit der Endung <code>.xml</code>, höchstens 2 MB und 20 000 Adressen. Besteht die alte Sitemap aus mehreren Dateien, importiere sie nacheinander.</p>
<p>Die alte Webseite darf einen anderen Namen haben als die neue: Übernommen wird nur, was nach dem Namen steht, zum Beispiel <code>/angebot.html</code>. Enthält eine Datei Adressen von mehreren Webseiten, wird sie abgelehnt.</p>
<p>Abgelehnt werden einzelne Adressen aus diesen Gründen:</p>
<ul>
    <li><strong>mit Anmeldung oder Port</strong>: Sie enthält einen Benutzernamen oder eine Portnummer, zum Beispiel <code>beispiel.ch:8080</code>.</li>
    <li><strong>mit Abfrage</strong>: Sie enthält ein Fragezeichen, zum Beispiel <code>/index.php?id=5</code>. Solche Adressen lassen sich nicht einzeln weiterleiten.</li>
    <li><strong>ungültige Zeichen</strong>: So kann keine Adresse einer Seite aussehen.</li>
</ul>
</section>
