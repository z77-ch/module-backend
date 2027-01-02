<?php

namespace Z77\Module\Backend\Ui\Seo;

use Z77\Shared\Seo\AddressState;

/** One row of the tab «Abweichungen». */
final class DeviationRow
{
    /** @param string|null $proposal the proposed target, only where a decision is needed */
    public function __construct(
        public readonly string $address,
        public readonly AddressState $state,
        public readonly ?\DateTimeImmutable $lastListed,
        public readonly ?string $proposal,
    ) {
    }
}
