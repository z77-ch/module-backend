<?php
/**
 * Webseiten › SEO › Sitemap, the action cell on both tabs (board SEO-2): «Sitemap erstellen». It
 * publishes, so it has the confirm look (owner 2027-01-02). The empty form carries the fetch
 * contract, the button stays the cell's only visible element.
 */
?>
<form id="seo-sitemap-publish" data-fetch-post="/backend/seo/sitemap/publish"></form>
<button type="submit" form="seo-sitemap-publish" class="be-btn be-btn--confirm">
    <svg class="be-icon" width="14" height="14" aria-hidden="true"><use href="#icon-check"/></svg>
    <span class="be-btn__label">Sitemap erstellen</span>
</button>
