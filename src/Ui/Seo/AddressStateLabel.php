<?php

namespace Z77\Module\Backend\Ui\Seo;

use Z77\Shared\Seo\AddressState;

/** The words and the badge of an address's state, the same on «Bestand» and under «Check» (boards SEO-2, SEO-3). */
final class AddressStateLabel
{
    private function __construct() {}

    public static function of(AddressState $state): string
    {
        return match ($state) {
            AddressState::Listed        => 'in der Sitemap',
            AddressState::Served        => 'erreichbar',
            AddressState::Missing       => 'fehlt',
            AddressState::TargetMissing => 'Ziel fehlt',
            AddressState::Returned      => 'wieder vorhanden',
            AddressState::Redirected    => 'weitergeleitet',
            AddressState::Gone          => '404',
            AddressState::Unchecked     => 'nicht geprüft',
        };
    }

    /** Under «Check» the row has to say why it stands there. */
    public static function asDeviation(AddressState $state): string
    {
        return $state === AddressState::Served ? 'erreichbar, nicht in der Sitemap' : self::of($state);
    }

    public static function badge(AddressState $state): string
    {
        return match ($state) {
            AddressState::Listed, AddressState::Returned, AddressState::Redirected => 'badge--success',
            AddressState::Missing, AddressState::TargetMissing                     => 'badge--warning',
            AddressState::Gone                                                     => 'badge--cancelled',
            AddressState::Served, AddressState::Unchecked                          => 'badge--muted',
        };
    }
}
