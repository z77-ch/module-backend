<?php

namespace Z77\Module\Backend\Ui\Seo;

use Z77\Shared\Listing\Column,
    Z77\Shared\Listing\ListDefinition,
    Z77\Shared\Listing\ListState,
    Z77\Shared\Listing\Parsers,
    Z77\Shared\Seo\ListedAddress
;

/** The window «Ziel wählen» (board SEO-3, `partials/listPicker`): Adresse · Sprache · Quelle, searched like the tab «Sitemap». */
final class TargetPicker
{
    public const ID = 'seo-target-find';

    public static function definition(): ListDefinition
    {
        return new ListDefinition(self::ID, [
            Column::slot('Übernehmen'),
            Column::search('f_address', 'Adresse', 'minmax(12rem, 2.4fr)', 'address', Parsers::text()),
            Column::search('f_language', 'Sprache', '6rem', 'language', Parsers::text()),
            Column::search('f_source', 'Quelle', 'minmax(7rem, 1fr)', 'source', Parsers::text()),
        ], 'address', 25);
    }

    /**
     * @param list<ListedAddress> $addresses
     * @return list<ListedAddress>
     */
    public static function apply(array $addresses, ListState $state): array
    {
        return SitemapListing::apply($addresses, $state);
    }
}
