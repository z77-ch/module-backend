<?php
namespace Z77\Module\Backend\Ui\Controllers\Seo;

use Z77\Core\Controller\AbstractBaseController,
    Z77\Core\DI,
    Z77\Core\Exception\NotFoundException,
    Z77\Core\Http\Response\BytesResponse,
    Z77\Shared\Attributes\Stateless,
    Z77\Shared\Seo\SitemapPublisher,
    Z77\Shared\Seo\SitemapResponse,
    Z77\Shared\Seo\SitemapUnavailableException
;

/**
 * `/sitemap.xml` and `/robots.txt` (reserved routes, `backendConfig`; SEO-AREA-001 §4.2). Public,
 * without a session, reads only. A project's own `public/sitemap.xml` or `public/robots.txt` wins:
 * the web server serves an existing file before PHP is asked.
 */
final class SitemapFileController extends AbstractBaseController
{
    #[Stateless]
    protected function serveAction(): SitemapResponse
    {
        $this->onlyAtTheRoot();
        if (CANONICAL_BASE_URL === '') {
            throw new NotFoundException('No sitemap without canonicalBaseUrl');
        }

        return $this->sitemap();
    }

    #[Stateless]
    protected function robotsAction(): BytesResponse
    {
        $this->onlyAtTheRoot();
        $lines = ['User-agent: *', 'Allow: /'];
        if (CANONICAL_BASE_URL !== '') {
            $lines[] = '';
            $lines[] = 'Sitemap: ' . CANONICAL_BASE_URL . '/sitemap.xml';
        }

        return $this->bytes(implode("\n", $lines) . "\n", 'robots.txt', 'text/plain; charset=utf-8');
    }

    /** The response helper of this one route; no other controller may send XML inline. */
    private function sitemap(): SitemapResponse
    {
        try {
            return new SitemapResponse((new SitemapPublisher())->served(), CANONICAL_BASE_URL, DI::getI18n()->getDefaultLanguage());
        } catch (SitemapUnavailableException $e) {
            return SitemapResponse::unavailable($e->retryAfter);
        }
    }

    /** A reserved route also matches `/fr/sitemap.xml` and `/sitemap.xml/x`; neither is a file of this site. */
    private function onlyAtTheRoot(): void
    {
        $request = DI::getRequest();
        if ($request->isLanguageFromUrl() || $request->getSlugs() !== []) {
            throw new NotFoundException('Only at the root of the site');
        }
    }
}
