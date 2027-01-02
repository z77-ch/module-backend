<?php

namespace Z77\Module\Backend\Ui\Seo;

use Z77\Shared\Seo\AddressDecision,
    Z77\Shared\Seo\AddressPath
;

/** One row of the tab «Entschieden». */
final class DecidedRow
{
    public function __construct(
        public readonly string $address,
        public readonly AddressDecision $decision,
    ) {
    }

    public function label(): string
    {
        return $this->decision->target === null ? '404' : 'Weiterleitung';
    }

    /** As a person reads it; empty for «404». */
    public function target(): string
    {
        return AddressPath::display($this->decision->target ?? '');
    }
}
