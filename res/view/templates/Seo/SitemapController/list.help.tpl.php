<?php
/**
 * Help for «SEO › Sitemap», tab «Sitemap» (ADR-048, HELP-003, SEO-AREA-001): what the button does,
 * which pages come in, what the header's notes and «Vorschau-Stand» mean; a section per column
 * (`data-help-field` = the column key). Also the KI-Assistent's knowledge (ADR-055).
 */
?>
<h3>Sitemap</h3>
<p>Die <strong>Sitemap</strong> sagt Suchmaschinen, welche Seiten deine Webseite hat. Diese Liste zeigt die Sitemap, die zurzeit veröffentlicht ist.</p>
<ul>
    <li><strong>Sitemap erstellen</strong> (oben links) sammelt alle aktuellen Seiten und veröffentlicht sie sofort. Mach das, wenn Seiten dazugekommen oder weggefallen sind.</li>
    <li><strong>Erstellt …</strong> (oben) sagt, wann und von wem sie zuletzt erstellt wurde. Auf der veröffentlichten Webseite geschieht das auch einmal täglich von selbst, dann steht dort «System».</li>
    <li><strong>Check</strong> (Kasten über der Liste) erscheint, wenn es alte Adressen gibt, für die du etwas entscheiden solltest.</li>
    <li><strong>sitemap.xml öffnen</strong> zeigt die Datei, die Suchmaschinen lesen.</li>
    <li>Steht oben «Noch nie erstellt», erhalten Suchmaschinen trotzdem eine Sitemap: Sie wird dann laufend berechnet.</li>
</ul>
<h4>Welche Seiten dabei sind</h4>
<ul>
    <li>Jede eingeschaltete Seite der Navigation, die ohne Anmeldung sichtbar ist, in jeder Sprache.</li>
    <li>Detailseiten, die ein Modul oder dein Projekt meldet, zum Beispiel einzelne Projekte.</li>
    <li>Nicht dabei sind ausgeschaltete Seiten und Seiten, die nicht gefunden werden sollen, zum Beispiel die Dankesseite nach einem Formular.</li>
</ul>
<h4>Hinweise im Kopf der Liste</h4>
<ul>
    <li><strong>4 neu, 2 entfallen seit dem Erstellen</strong>: So stark weicht deine Webseite von der veröffentlichten Sitemap ab. Erstelle sie neu.</li>
    <li><strong>Nicht automatisch erstellt</strong>: Beim täglichen Lauf fehlte mehr als die Hälfte der Seiten. Darum blieb die bisherige Sitemap stehen. Ist das so gewollt, erstelle sie von Hand, sonst melde es deiner Betreuung.</li>
    <li><strong>1 Adresse von «…» ungültig</strong>: Ein Modul hat eine Adresse gemeldet, die keine Seite dieser Webseite sein kann. Sie fehlt in der Sitemap. Melde es deiner Betreuung.</li>
    <li><strong>Fehler in der Quelle «…»</strong>: Ein Modul kann seine Seiten zurzeit nicht melden. Die bisherige Sitemap gilt weiter, neu erstellen geht erst wieder, wenn der Fehler behoben ist.</li>
</ul>
<h4>Vorschau-Stand</h4>
<p>Steht oben «Vorschau-Stand», arbeitest du nicht auf der veröffentlichten Webseite, sondern auf einer Vorschau. Die Sitemap, die du hier erstellst, gilt nur für die Vorschau.</p>
<section data-help-field="f_address">
<h3>Adresse</h3>
<p>Die Adresse der Seite ohne den Namen der Webseite. Suche: ein Teil der Adresse, zum Beispiel <code>projekte</code>.</p>
</section>
<section data-help-field="f_language">
<h3>Sprache</h3>
<p>Die Sprache der Seite als Kürzel. Suche: zum Beispiel <code>fr</code>.</p>
</section>
<section data-help-field="f_source">
<h3>Quelle</h3>
<p>Woher die Seite stammt: «Navigation» oder der Name des Moduls, das sie meldet. Suche: ein Teil des Namens.</p>
</section>
<section data-help-field="changed">
<h3>Geändert</h3>
<p>Wann der Inhalt zuletzt geändert wurde. Leer, wenn es nicht bekannt ist, zum Beispiel bei Seiten der Navigation.</p>
</section>
