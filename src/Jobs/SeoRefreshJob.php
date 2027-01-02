<?php

namespace Z77\Module\Backend\Jobs;

use Z77\Shared\Jobs\Job;
use Z77\Shared\Jobs\JobContext;
use Z77\Shared\Jobs\JobResult;
use Z77\Shared\Seo\AddressCheck;
use Z77\Shared\Seo\AddressDecisions;
use Z77\Shared\Seo\CheckStore;
use Z77\Shared\Seo\CurrentAddresses;
use Z77\Shared\Seo\SeoCheckMailer;
use Z77\Shared\Seo\SitemapPublisher;
use Z77\Shared\Seo\SitemapStore;
use Z77\Shared\Site\LiveDoor;

/**
 * Once a day on the live site: publishes the sitemap, checks the stock, mails what newly needs a
 * decision (SEO-AREA-001 §4.1, §6). It deletes nothing, so it ships a schedule (jobs.md).
 *
 * Guard: when more than half the addresses of the published sitemap are gone, it does not publish. A
 * source that answers nothing after a code change must not empty the sitemap by itself; the check and
 * the mail still run, and a person can publish with the button.
 *
 * Single slice: the set is computed from indexes, a few thousand rows.
 */
final class SeoRefreshJob implements Job
{
    private const ACTOR = 'System';

    public function run(JobContext $context): JobResult
    {
        if (!LiveDoor::current()->isLive()) {
            return JobResult::done('not the live site (DEBUG is on), nothing done');
        }
        if (CANONICAL_BASE_URL === '') {
            return JobResult::done('no canonicalBaseUrl in config/client/systemConfig.inc.php, nothing done');
        }
        $current   = CurrentAddresses::fromInstallation()->compute();
        $published = (new SitemapStore())->load();
        $heldBack  = $published !== null && 2 * count($current->listed) < count($published->entries);
        if ($heldBack) {
            (new AddressCheck())->run(self::ACTOR, $current, heldBack: true);
        } else {
            (new SitemapPublisher())->publish(self::ACTOR, $current); // checks too
        }
        $result = (new CheckStore())->load() ?? throw new \RuntimeException('The check left no result in var/state/seo');

        return JobResult::done(sprintf(
            '%s; %s',
            $heldBack
                ? sprintf('sitemap NOT published: %d of %d addresses left', count($current->listed), count($published->entries))
                : sprintf('sitemap published: %d addresses', count($current->listed)),
            (new SeoCheckMailer())->send($result, new AddressDecisions())
        ));
    }
}
