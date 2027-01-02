<?php
/**
 * Help for «SEO › Check», tab «Abweichungen» (ADR-048, HELP-003, SEO-AREA-001): what the check compares,
 * when it runs, the states, the mail; a section per column. Also the KI-Assistent's knowledge.
 */
?>
<h3>Check</h3>
<p>Der <strong>Check</strong> sucht Adressen, die deine Webseite einmal hatte und heute nicht mehr kennt. Wer so eine Adresse aufruft, zum Beispiel über Google oder einen alten Link, sieht sonst nur die Fehlerseite «404».</p>
<ul>
    <li><strong>Prüfen</strong> (oben links) vergleicht den Bestand mit der Webseite, wie sie jetzt ist.</li>
    <li>Dasselbe läuft auf der veröffentlichten Webseite einmal täglich von selbst, und immer nach «Sitemap erstellen» und nach einem Import.</li>
    <li><strong>Geprüft …</strong> (oben) sagt, wann zuletzt geprüft wurde.</li>
</ul>
<h4>Entscheiden</h4>
<ul>
    <li>Der <strong>Stift</strong> öffnet eine Adresse. Dort leitest du sie auf eine Seite weiter oder setzt sie auf 404.</li>
    <li><strong>Vorschlag übernehmen</strong> leitet alle angekreuzten Adressen weiter, jede auf ihren eigenen Vorschlag.</li>
    <li><strong>404 …</strong> setzt alle angekreuzten Adressen auf 404: Diese Seiten gibt es nicht mehr, und das ist richtig so.</li>
    <li>Solange du nichts entscheidest, bleibt die Adresse in der Liste und antwortet mit 404. Was du entschieden hast, steht unter <strong>Entschieden</strong>.</li>
</ul>
<h4>Stand (Auswahl oben)</h4>
<ul>
    <li><strong>Zu entscheiden</strong>: Adressen, für die du etwas tun solltest. So öffnet die Liste.</li>
    <li><strong>Alle</strong>: zeigt auch die Hinweise.</li>
</ul>
<h4>Mail</h4>
<p>Findet der tägliche Lauf neue Adressen zu entscheiden, schickt er eine Mail «Adressen ohne Ziel». Jede Adresse wird nur einmal gemeldet. Den Empfänger trägst du unter Service › E-Mail beim Eintrag «seoCheck» ein. Ohne Empfänger gibt es keine Mail. «Prüfen» von Hand verschickt nie eine Mail.</p>
<h4>Vorschau-Stand</h4>
<p>Steht oben «Vorschau-Stand», arbeitest du auf einer Vorschau. Geprüft wird dann die Webseite, wie sie in der Vorschau ist. Ein Entscheid gilt auch für die veröffentlichte Webseite, sobald es sein Ziel dort gibt.</p>
<section data-help-field="f_address">
<h3>Adresse</h3>
<p>Die Adresse ohne den Namen der Webseite. Suche: ein Teil der Adresse.</p>
</section>
<section data-help-field="f_state">
<h3>Stand</h3>
<ul>
    <li><strong>fehlt</strong>: Die Seite gibt es nicht mehr.</li>
    <li><strong>Ziel fehlt</strong>: Die Adresse wird weitergeleitet, aber die Seite am Ziel gibt es nicht mehr.</li>
    <li><strong>erreichbar, nicht in der Sitemap</strong>: Die Seite gibt es noch, sie ist aber ausgeschaltet oder soll nicht gefunden werden. Du musst nichts tun.</li>
    <li><strong>wieder vorhanden</strong>: Für die Adresse gibt es einen Entscheid, aber die Seite ist zurück. Die Seite wird gezeigt, der Entscheid ruht.</li>
</ul>
<p>Suche: ein Teil des Worts, zum Beispiel <code>fehlt</code>.</p>
</section>
<section data-help-field="last">
<h3>Zuletzt in der Sitemap</h3>
<p>Wann die Adresse zum letzten Mal veröffentlicht wurde. Leer bei importierten Adressen, die diese Webseite nie hatte.</p>
</section>
<section data-help-field="proposal">
<h3>Vorschlag</h3>
<p>Die nächste Seite oberhalb der Adresse, zum Beispiel die Übersicht der Projekte für ein einzelnes Projekt. Gibt es keine, ist es die Startseite.</p>
</section>
