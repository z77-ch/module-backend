<?php
namespace Z77\Module\Backend\Ui\Controllers\Seo;

use Z77\Core\DI,
    Z77\Core\Http\Response\FetchResponse,
    Z77\Core\Http\Response\HtmlResponse,
    Z77\Core\Services\TemplateRenderer,
    Z77\Module\Backend\Ui\Controllers\BackendAbstractController,
    Z77\Module\Backend\Ui\Seo\SitemapListing,
    Z77\Module\Backend\Ui\Seo\StockListing,
    Z77\Shared\Attributes\Fetch,
    Z77\Shared\Attributes\HttpMethod,
    Z77\Shared\Dashboard\Severity,
    Z77\Shared\Listing\ColumnChoice,
    Z77\Shared\Listing\ListDefinition,
    Z77\Shared\Seo\AddressCheck,
    Z77\Shared\Seo\AddressDecisions,
    Z77\Shared\Seo\AddressSet,
    Z77\Shared\Seo\AddressState,
    Z77\Shared\Seo\AddressStock,
    Z77\Shared\Seo\CheckResult,
    Z77\Shared\Seo\CheckStore,
    Z77\Shared\Seo\CurrentAddresses,
    Z77\Shared\Seo\SitemapPublisher,
    Z77\Shared\Seo\SitemapRefusedException,
    Z77\Shared\Seo\SitemapSnapshot,
    Z77\Shared\Seo\SitemapSourceException,
    Z77\Shared\Seo\SitemapStore,
    Z77\Shared\Seo\SitemapXml,
    Z77\Shared\Seo\StockImport,
    Z77\Shared\Seo\StockImportException,
    Z77\Shared\Site\LiveDoor,
    Z77\Shared\Upload\UploadPolicy
;

/**
 * Webseiten › SEO › Sitemap (SEO-AREA-001, metadata.md, board SEO-2). The tab «Sitemap» shows what
 * THIS release has published; «Sitemap erstellen» computes and publishes, in the request — the person
 * needs the result on the screen, and on a staging door no job runner would do it for that release. The
 * tab «Bestand» (`stock`) shows the addresses shared by all doors, its window imports an old sitemap.
 *
 * URL: /backend/seo/sitemap/{action}. Role: the module's ADMIN.
 */
class SitemapController extends BackendAbstractController
{
    /** The tab «Bestand» has no menu entry of its own. */
    protected const NAV_CURSOR = '/backend/seo/sitemap/list';

    private const IMPORT_REFUSALS = [
        StockImportException::TOO_LARGE     => 'Die Datei ist zu gross',
        StockImportException::DOCTYPE       => 'Die Datei enthält einen DOCTYPE und wird nicht gelesen',
        StockImportException::NO_SITEMAP    => 'Die Datei ist keine Sitemap',
        StockImportException::INDEX         => 'Die Datei ist ein Verzeichnis von Sitemaps, bitte die einzelnen Sitemaps importieren',
        StockImportException::TOO_MANY      => 'Die Datei enthält mehr als ' . StockImport::MAX_ADDRESSES . ' Adressen',
        StockImportException::EMPTY         => 'Die Datei enthält keine Adressen',
        StockImportException::SEVERAL_HOSTS => 'Die Datei enthält Adressen von mehreren Webseiten: ',
    ];

    protected function listAction(): HtmlResponse
    {
        $request    = DI::getRequest();
        $definition = ColumnChoice::apply(SitemapListing::definition());
        $state      = $definition->readRequest($request);
        $snapshot   = (new SitemapStore())->load();
        $check      = (new CheckStore())->load();
        $rows       = SitemapListing::apply($snapshot?->entries ?? [], $state);
        $paging     = $state->paging(count($rows));

        return $this->html($this->frame($snapshot, 'list', 'Hilfe: Sitemap') + [
            'rows'       => array_slice($rows, $paging->offset(), $paging->pageSize),
            'notes'      => $this->notes($snapshot, $check),
            'checkStep'  => $this->checkStep($check),
            'definition' => $definition,
            'state'      => $state,
            'paging'     => $paging,
        ]);
    }

    #[Fetch, HttpMethod('POST')]
    protected function publishAction(): FetchResponse
    {
        try {
            $snapshot = (new SitemapPublisher())->publish($this->userName());
        } catch (SitemapRefusedException $e) {
            return $this->fetchError($e->getCode() === SitemapRefusedException::TOO_MANY
                ? 'Nicht erstellt: mehr als ' . SitemapXml::MAX_ADDRESSES . ' Adressen'
                : 'Nicht erstellt: die Adresse der Webseite fehlt (canonicalBaseUrl in config/client/systemConfig.inc.php)');
        } catch (SitemapSourceException $e) {
            error_log($e->getMessage());
            return $this->fetchError('Nicht erstellt: Fehler in der Quelle «' . $e->label . '». Die bisherige Sitemap gilt weiter.');
        }
        $count = count($snapshot->entries);
        $this->messageService->pushFlashAfterRedirect('success', 'Sitemap erstellt: ' . $count . ($count === 1 ? ' Adresse' : ' Adressen'));

        return $this->fetch()->setStatus('success')->addCommand('reload');
    }

    protected function stockAction(): HtmlResponse
    {
        $definition = ColumnChoice::apply(StockListing::definition());
        $state      = $definition->readRequest(DI::getRequest());
        $states     = $this->states((new CheckStore())->load());
        $rows       = StockListing::apply((new AddressStock())->all(), $states, $state);
        $paging     = $state->paging(count($rows));

        return $this->html($this->frame((new SitemapStore())->load(), 'stock', 'Hilfe: Bestand') + [
            'rows'       => array_slice($rows, $paging->offset(), $paging->pageSize),
            'states'     => $states,
            'definition' => $definition,
            'state'      => $state,
            'paging'     => $paging,
        ]);
    }

    /** The window «Bestand importieren». */
    #[Fetch, HttpMethod('GET')]
    protected function importAction(): HtmlResponse
    {
        $this->help->attach('Seo/SitemapController/import.help', self::NAMESPACE, [], 'Hilfe: Bestand importieren');
        $response = $this->html(['policy' => $this->importPolicy()]);
        $this->layoutManager->removeSection('main');
        $this->layoutManager->addPartials('import', 'Seo/SitemapController', self::NAMESPACE);

        return $response;
    }

    /**
     * «Prüfen» reads the file and writes nothing; «Importieren» reads the same file again and writes.
     * A file other than the one that was checked is checked again instead.
     */
    #[Fetch, HttpMethod('POST')]
    protected function importRunAction(): FetchResponse
    {
        $request = DI::getRequest();
        $file    = $request->getUploadedFile('file');
        $refusal = $file === null ? 'keine Datei empfangen' : $this->importPolicy()->check($file);
        if ($refusal !== null) {
            return $this->importRefused($file === null || $file->error === UPLOAD_ERR_NO_FILE ? 'Bitte eine Datei wählen' : 'Die Datei ist ' . $refusal);
        }
        $bytes = (string) $file->bytes();
        try {
            $import = StockImport::read($bytes);
        } catch (StockImportException $e) {
            return $this->importRefused(self::IMPORT_REFUSALS[$e->getCode()] . $e->hosts);
        }
        $stock       = new AddressStock();
        $fingerprint = hash('sha256', $bytes);
        $asked       = $request->getPostParameter('op') === 'import';
        if ($asked && $request->getPostParameter('_fingerprint') === $fingerprint) {
            $new = $stock->import($import->addresses, new \DateTimeImmutable());
            $this->messageService->pushFlash('success', $new . ($new === 1 ? ' Adresse' : ' Adressen') . ' importiert');
            try {
                (new AddressCheck())->run($this->userName());
            } catch (SitemapSourceException $e) {
                error_log($e->getMessage());
                $this->messageService->pushFlash('error', 'Nicht geprüft: Fehler in der Quelle «' . $e->label . '»');
            }

            return $this->fetch()->setStatus('success')
                ->addCommand('close-window')
                ->addCommand('refresh-region', ['name' => StockListing::definition()->region()]);
        }
        $known = array_flip(array_map(static fn($row): string => $row->address, $stock->all()));
        $new   = count(array_filter($import->addresses, static fn(string $address): bool => !isset($known[$address])));

        return $this->importAnswer('success', '', $fingerprint, (new TemplateRenderer(self::NAMESPACE))->partial('Seo/SitemapController/_importRead', [
            'notice'  => $asked ? 'Andere Datei, neu geprüft. Noch nichts importiert.' : '',
            'host'    => $import->host,
            'new'     => $new,
            'known'   => count($import->addresses) - $new,
            'refused' => $import->refused,
        ]));
    }

    private function importRefused(string $reason): FetchResponse
    {
        return $this->importAnswer('error', $reason, '', '');
    }

    /**
     * The three parts of the window that an answer changes, always all of them: a reason from before or
     * the counts of another file must not stay. The field itself is not touched, it keeps its file (a
     * field error through `setField()` would stay too: nothing takes it back in a window).
     */
    private function importAnswer(string $status, string $error, string $fingerprint, string $read): FetchResponse
    {
        return $this->fetch()->setStatus($status)
            ->addCommand('update-html', ['target' => '#seo-stock-import-error', 'html' => e($error)])
            ->addCommand('update-html', ['target' => '#seo-stock-import-actions', 'html' => (new TemplateRenderer(self::NAMESPACE))->partial('Seo/SitemapController/_importActions', ['fingerprint' => $fingerprint])])
            ->addCommand('update-html', ['target' => '#seo-stock-import-read', 'html' => $read]);
    }

    private function importPolicy(): UploadPolicy
    {
        return new UploadPolicy(
            endpoint: '/backend/seo/sitemap/import-run',
            field: 'file',
            multiple: false,
            accept: ['.xml'],
            maxBytes: StockImport::MAX_BYTES,
            onConflict: UploadPolicy::CONFLICT_ERROR,
            shape: 'field',
        );
    }

    /**
     * What action cell and toolbar need on every tab, and the help — a page request only (HELP-003).
     *
     * @return array<string, mixed>
     */
    private function frame(?SitemapSnapshot $snapshot, string $help, string $title): array
    {
        if (!ListDefinition::isFetch(DI::getRequest())) {
            $this->help->attach('Seo/SitemapController/' . $help . '.help', self::NAMESPACE, [], $title, toolbar: true);
        }

        return ['snapshot' => $snapshot, 'isLive' => LiveDoor::current()->isLive()];
    }

    /**
     * What the list's header says beside the count: how the site differs from the published sitemap,
     * and what the computation could not use.
     *
     * @return list<string>
     */
    private function notes(?SitemapSnapshot $snapshot, ?CheckResult $check): array
    {
        try {
            $current = CurrentAddresses::fromInstallation()->compute();
        } catch (\Throwable $e) {
            // The list shows the published sitemap all the same; only the comparison is missing.
            error_log($e->getMessage());

            return [$e instanceof SitemapSourceException
                ? 'Fehler in der Quelle «' . $e->label . '»'
                : 'Fehler beim Berechnen, siehe Fehlerprotokoll'];
        }
        $notes = $snapshot === null ? [] : $this->difference($snapshot, $current);
        if ($check?->heldBack) {
            $notes[] = 'Nicht automatisch erstellt: mehr als die Hälfte der Seiten fehlt';
        }
        foreach ($current->invalid as $label => $count) {
            $notes[] = $count . ($count === 1 ? ' Adresse' : ' Adressen') . ' von «' . $label . '» ungültig';
        }

        return $notes;
    }

    /**
     * The step box «Check» ({@see partials/listStep}); null = nothing to decide.
     *
     * @return array{title: string, text: string, href: string, severity: Severity}|null
     */
    private function checkStep(?CheckResult $check): ?array
    {
        $open = count($check?->toDecide(new AddressDecisions()) ?? []);

        return $open === 0 ? null : [
            'title'    => 'Check',
            'text'     => $open . ($open === 1 ? ' Adresse' : ' Adressen') . ' zu entscheiden',
            'href'     => '/backend/seo/address-check/list',
            'severity' => Severity::Todo,
        ];
    }

    /** @return \Closure(string): AddressState */
    private function states(?CheckResult $check): \Closure
    {
        $decisions = new AddressDecisions();

        return static fn(string $address): AddressState => $check?->stateOf($address, $decisions) ?? AddressState::Unchecked;
    }

    private function userName(): string
    {
        return trim(DI::getAuthService()->getCurrentUser()->getUserName());
    }

    /** @return list<string> */
    private function difference(SitemapSnapshot $snapshot, AddressSet $current): array
    {
        $published = array_flip(array_column(array_map(static fn($entry) => $entry->toArray(), $snapshot->entries), 'address'));
        $parts     = array_filter([
            'neu'       => count(array_diff_key($current->listed, $published)),
            'entfallen' => count(array_diff_key($published, $current->listed)),
        ]);

        return $parts === [] ? [] : [implode(', ', array_map(static fn(string $word, int $n): string => "{$n} {$word}", array_keys($parts), $parts)) . ' seit dem Erstellen'];
    }
}
