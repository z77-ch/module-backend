<?php

namespace Z77\Module\Backend\Ui\Seo;

use Z77\Shared\Listing\Column,
    Z77\Shared\Listing\ListDefinition,
    Z77\Shared\Listing\ListState,
    Z77\Shared\Listing\Parsers,
    Z77\Shared\Seo\AddressPath,
    Z77\Shared\Seo\AddressState,
    Z77\Shared\Seo\KnownAddress
;

/**
 * Webseiten › SEO › Sitemap, tab «Bestand», as a standard list (listing.md, board SEO-2): Adresse ·
 * Herkunft · Erstmals · Zuletzt in der Sitemap · Stand. Read only, no leading cell.
 */
final class StockListing
{
    public const ID = 'seo-stock-find';

    private const ORIGINS = [KnownAddress::SITEMAP => 'Sitemap', KnownAddress::IMPORT => 'Import'];

    public static function definition(): ListDefinition
    {
        return new ListDefinition(self::ID, [
            Column::search('f_address', 'Adresse', 'minmax(12rem, 2.4fr)', 'address', Parsers::text(), fixed: true),
            Column::search('f_origin', 'Herkunft', '7rem', 'origin', Parsers::text(), priority: '3'),
            Column::plain('Erstmals', '7rem', 'first', priority: '3', descendingFirst: true, id: 'first'),
            Column::plain('Zuletzt in der Sitemap', '11rem', 'last', priority: '3', descendingFirst: true, id: 'last'),
            Column::search('f_state', 'Stand', '9rem', 'state', Parsers::text()),
        ], 'address', 50);
    }

    public static function originLabel(KnownAddress $row): string
    {
        return self::ORIGINS[$row->origin] ?? $row->origin;
    }

    /**
     * @param list<KnownAddress>             $known
     * @param \Closure(string): AddressState $states what the last check says about an address
     * @return list<KnownAddress>
     */
    public static function apply(array $known, \Closure $states, ListState $state): array
    {
        $rows = array_filter($known, static fn(KnownAddress $row): bool => RowSearch::has(AddressPath::display($row->address), $state->parsed('f_address'))
            && RowSearch::has(self::originLabel($row), $state->parsed('f_origin'))
            && RowSearch::has(AddressStateLabel::of($states($row->address)), $state->parsed('f_state')));

        return RowSearch::sort($rows, $state, static fn(KnownAddress $row): string => match ($state->sort) {
            'origin' => self::originLabel($row),
            'first'  => $row->firstSeen->format('YmdHis'),
            'last'   => $row->lastListed?->format('YmdHis') ?? '',
            'state'  => AddressStateLabel::of($states($row->address)),
            default  => $row->address,
        }, static fn(KnownAddress $row): string => $row->address);
    }
}
