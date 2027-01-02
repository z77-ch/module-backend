<?php

namespace Z77\Module\Backend\Ui\Seo;

use Z77\Shared\Listing\Column,
    Z77\Shared\Listing\ListDefinition,
    Z77\Shared\Listing\ListState,
    Z77\Shared\Listing\Parsers,
    Z77\Shared\Seo\AddressPath,
    Z77\Shared\Seo\ListedAddress
;

/**
 * Webseiten › SEO › Sitemap, tab «Sitemap», as a standard list (listing.md, board SEO-2): Adresse ·
 * Sprache · Quelle · Geändert. Read only, no leading cell. The rows come from a file, so search,
 * sort and paging work over the loaded rows.
 */
final class SitemapListing
{
    public const ID = 'seo-sitemap-find';

    public static function definition(): ListDefinition
    {
        return new ListDefinition(self::ID, [
            Column::search('f_address', 'Adresse', 'minmax(12rem, 2.4fr)', 'address', Parsers::text(), fixed: true),
            Column::search('f_language', 'Sprache', '6rem', 'language', Parsers::text()),
            Column::search('f_source', 'Quelle', 'minmax(7rem, 1fr)', 'source', Parsers::text(), priority: '2'),
            Column::plain('Geändert', '7rem', 'changed', priority: '2', descendingFirst: true, id: 'changed'),
        ], 'address', 50);
    }

    /**
     * @param list<ListedAddress> $entries
     * @return list<ListedAddress>
     */
    public static function apply(array $entries, ListState $state): array
    {
        $rows = array_filter($entries, static fn(ListedAddress $row): bool => RowSearch::has(AddressPath::display($row->address), $state->parsed('f_address'))
            && RowSearch::has($row->language, $state->parsed('f_language'))
            && RowSearch::has($row->source, $state->parsed('f_source')));

        return RowSearch::sort($rows, $state, static fn(ListedAddress $row): string => match ($state->sort) {
            'language' => $row->language,
            'source'   => mb_strtolower($row->source),
            'changed'  => $row->lastModified?->format('YmdHis') ?? '',
            default    => $row->address,
        }, static fn(ListedAddress $row): string => $row->address);
    }
}
