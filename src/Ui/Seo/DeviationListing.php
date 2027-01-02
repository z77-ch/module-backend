<?php

namespace Z77\Module\Backend\Ui\Seo;

use Z77\Shared\Listing\Column,
    Z77\Shared\Listing\ListDefinition,
    Z77\Shared\Listing\ListState,
    Z77\Shared\Listing\Parsers,
    Z77\Shared\Seo\AddressPath
;

/**
 * Webseiten › SEO › Check, tab «Abweichungen», as a standard list (listing.md, board SEO-3): the selection ·
 * the pencil · Adresse · Stand · Zuletzt in der Sitemap · Vorschlag. It opens on what needs a decision (owner 2027-01-02);
 * «Alle» adds the hints.
 */
final class DeviationListing
{
    public const ID = 'seo-check-find';

    /** The form of the selection: its checkboxes, «Vorschlag übernehmen» and «404 …» belong to it. */
    public const SELECTION = 'seo-check-selection';

    /** The toolbar filter, an extra of the list. */
    public const FILTER = ['open' => 'Zu entscheiden', 'all' => 'Alle'];

    public static function definition(): ListDefinition
    {
        return new ListDefinition(self::ID, [
            Column::checkAll(self::SELECTION),
            Column::slot('Öffnen'),
            Column::search('f_address', 'Adresse', 'minmax(12rem, 2fr)', 'address', Parsers::text(), fixed: true),
            Column::search('f_state', 'Stand', 'minmax(9rem, 1.2fr)', 'state', Parsers::text()),
            Column::plain('Zuletzt in der Sitemap', '11rem', 'last', priority: '2', descendingFirst: true, id: 'last'),
            Column::plain('Vorschlag', 'minmax(8rem, 1.2fr)', 'proposal', priority: '2', id: 'proposal'),
        ], 'address', 50, ['show' => array_keys(self::FILTER)]);
    }

    /**
     * @param list<DeviationRow> $rows
     * @return list<DeviationRow>
     */
    public static function apply(array $rows, ListState $state): array
    {
        $open = $state->extra('show') === 'open';
        $rows = array_filter($rows, static fn(DeviationRow $row): bool => (!$open || $row->state->needsDecision())
            && RowSearch::has(AddressPath::display($row->address), $state->parsed('f_address'))
            && RowSearch::has(AddressStateLabel::asDeviation($row->state), $state->parsed('f_state')));

        return RowSearch::sort($rows, $state, static fn(DeviationRow $row): string => match ($state->sort) {
            'state'    => AddressStateLabel::asDeviation($row->state),
            'last'     => $row->lastListed?->format('YmdHis') ?? '',
            'proposal' => $row->proposal ?? '',
            default    => $row->address,
        }, static fn(DeviationRow $row): string => $row->address);
    }
}
