<?php
namespace Z77\Module\Backend\Dashboard;

use Z77\Shared\Auth\AuthUser;
use Z77\Shared\Dashboard\DashboardContributor;
use Z77\Shared\Dashboard\DashboardEntry;
use Z77\Shared\Dashboard\Severity;
use Z77\Shared\Seo\AddressDecisions;
use Z77\Shared\Seo\CheckStore;

/**
 * The tile «Webseiten»: how many addresses need a decision, by the last check of the release the
 * backend runs in (SEO-AREA-001). Two file reads, no check.
 */
final class SeoDashboard implements DashboardContributor
{
    public function entries(AuthUser $user): iterable
    {
        $open = count((new CheckStore())->load()?->toDecide(new AddressDecisions()) ?? []);

        return $open === 0 ? [] : [DashboardEntry::pending(
            Severity::Todo,
            $open === 1 ? 'Adresse zu entscheiden' : 'Adressen zu entscheiden',
            ['backend', 'seo', 'address-check', 'list'],
            [],
            $open
        )];
    }
}
