<?php

namespace Z77\Module\Backend\Ui\Seo;

use Z77\Shared\Listing\Column,
    Z77\Shared\Listing\ListDefinition,
    Z77\Shared\Listing\ListState,
    Z77\Shared\Listing\Parsers,
    Z77\Shared\Seo\AddressPath
;

/**
 * Webseiten › SEO › Check, tab «Entschieden», as a standard list (listing.md, board SEO-3): the pencil ·
 * Adresse · Entscheid · Ziel · Von · Zeitpunkt, the newest decision first.
 */
final class DecidedListing
{
    public const ID = 'seo-decided-find';

    public static function definition(): ListDefinition
    {
        return new ListDefinition(self::ID, [
            Column::slot('Öffnen'),
            Column::search('f_address', 'Adresse', 'minmax(12rem, 2fr)', 'address', Parsers::text(), fixed: true),
            Column::search('f_decision', 'Entscheid', 'minmax(8rem, 1fr)', 'decision', Parsers::text()),
            Column::search('f_target', 'Ziel', 'minmax(8rem, 1.4fr)', 'target', Parsers::text(), priority: '2'),
            Column::search('f_by', 'Von', 'minmax(7rem, 1fr)', 'by', Parsers::text(), priority: '3'),
            Column::plain('Zeitpunkt', '9rem', 'at', priority: '3', descendingFirst: true, id: 'at'),
        ], 'at', 50);
    }

    /**
     * @param list<DecidedRow> $rows
     * @return list<DecidedRow>
     */
    public static function apply(array $rows, ListState $state): array
    {
        $rows = array_filter($rows, static fn(DecidedRow $row): bool => RowSearch::has(AddressPath::display($row->address), $state->parsed('f_address'))
            && RowSearch::has($row->label(), $state->parsed('f_decision'))
            && RowSearch::has($row->target(), $state->parsed('f_target'))
            && RowSearch::has($row->decision->decidedBy, $state->parsed('f_by')));

        return RowSearch::sort($rows, $state, static fn(DecidedRow $row): string => match ($state->sort) {
            'decision' => $row->label(),
            'target'   => $row->target(),
            'by'       => mb_strtolower($row->decision->decidedBy),
            'at'       => $row->decision->decidedAt->format('YmdHis'),
            default    => $row->address,
        }, static fn(DecidedRow $row): string => $row->address);
    }
}
