<?php
namespace Z77\Module\Backend\Ui\Controllers\Seo;

use Z77\Core\DI,
    Z77\Core\Http\WindowOrigin,
    Z77\Core\Http\Response\FetchResponse,
    Z77\Core\Http\Response\HtmlResponse,
    Z77\Core\Http\Response\RedirectResponse,
    Z77\Core\Services\TemplateRenderer,
    Z77\Module\Backend\Ui\Controllers\BackendAbstractController,
    Z77\Module\Backend\Ui\Seo\DecidedListing,
    Z77\Module\Backend\Ui\Seo\DecidedRow,
    Z77\Module\Backend\Ui\Seo\DeviationListing,
    Z77\Module\Backend\Ui\Seo\DeviationRow,
    Z77\Module\Backend\Ui\Seo\TargetPicker,
    Z77\Shared\Attributes\Csrf,
    Z77\Shared\Attributes\Fetch,
    Z77\Shared\Attributes\HttpMethod,
    Z77\Shared\Attributes\Page,
    Z77\Shared\Listing\ColumnChoice,
    Z77\Shared\Listing\ListDefinition,
    Z77\Shared\Listing\ListPicker,
    Z77\Shared\Listing\ListState,
    Z77\Shared\Seo\AddressCheck,
    Z77\Shared\Seo\AddressDecisions,
    Z77\Shared\Seo\AddressPath,
    Z77\Shared\Seo\AddressState,
    Z77\Shared\Seo\AddressStock,
    Z77\Shared\Seo\CheckResult,
    Z77\Shared\Seo\CheckStore,
    Z77\Shared\Seo\KnownAddress,
    Z77\Shared\Seo\RedirectTargets,
    Z77\Shared\Seo\SitemapSourceException,
    Z77\Shared\Site\LiveDoor
;

/**
 * Webseiten › SEO › Check (SEO-AREA-001, metadata.md, board SEO-3): the addresses of the stock that are
 * no page of the site any more, and what was decided about them. The check belongs to the release that
 * made it; «Prüfen» runs it in the request, on every door, and never sends a mail (that is the daily
 * job's). The decisions are shared by every door.
 *
 * A request names an address by its key ({@see AddressPath::key()}), looked up in the stock: nothing but
 * an address of the stock can be decided. Each one is judged again before it is written.
 *
 * URL: /backend/seo/address-check/{action}. Role: the module's ADMIN.
 */
class AddressCheckController extends BackendAbstractController
{
    private const BASE = '/backend/seo/address-check';

    /** Context of the entity token: a window decides about the addresses it was opened for. */
    private const TOKEN = 'seoDecision';

    protected function listAction(): HtmlResponse
    {
        $definition = ColumnChoice::apply(DeviationListing::definition());
        $state      = $definition->readRequest(DI::getRequest());
        $result     = (new CheckStore())->load();
        $rows       = DeviationListing::apply($this->deviations($result), $state);
        $paging     = $state->paging(count($rows));

        return $this->html($this->frame($result, 'list', 'Hilfe: Check') + [
            'rows'       => array_slice($rows, $paging->offset(), $paging->pageSize),
            'definition' => $definition,
            'state'      => $state,
            'paging'     => $paging,
        ]);
    }

    protected function decidedAction(): HtmlResponse
    {
        $definition = ColumnChoice::apply(DecidedListing::definition());
        $state      = $definition->readRequest(DI::getRequest());
        $rows       = [];
        foreach ((new AddressDecisions())->all() as $address => $decision) {
            $rows[] = new DecidedRow($address, $decision);
        }
        $rows   = DecidedListing::apply($rows, $state);
        $paging = $state->paging(count($rows));

        return $this->html($this->frame((new CheckStore())->load(), 'decided', 'Hilfe: Entschieden') + [
            'rows'       => array_slice($rows, $paging->offset(), $paging->pageSize),
            'definition' => $definition,
            'state'      => $state,
            'paging'     => $paging,
        ]);
    }

    #[Fetch, HttpMethod('POST')]
    protected function runAction(): FetchResponse
    {
        try {
            $open = count((new AddressCheck())->run($this->userName())->toDecide(new AddressDecisions()));
        } catch (SitemapSourceException $e) {
            error_log($e->getMessage());
            return $this->fetchError('Nicht geprüft: Fehler in der Quelle «' . $e->label . '». Das bisherige Ergebnis gilt weiter.');
        }
        $this->messageService->pushFlashAfterRedirect('success', 'Geprüft: ' . ($open === 0 ? 'nichts zu entscheiden' : $open . ($open === 1 ? ' Adresse' : ' Adressen') . ' zu entscheiden'));

        return $this->fetch()->setStatus('success')->addCommand('reload');
    }

    /** The window «Adresse». Its field holds the target of today, else the proposal. */
    #[Fetch, HttpMethod('GET')]
    protected function addressAction(): HtmlResponse|FetchResponse
    {
        $known = $this->asked()[0] ?? null;
        if ($known === null) {
            return $this->notDecidable();
        }
        $decision = (new AddressDecisions())->of($known->address);
        $targets  = $this->targets();
        $target   = $decision?->target !== null && $targets?->has($decision->target) ? $decision->target : $targets?->proposalFor($known->address);
        $this->help->attach('Seo/AddressCheckController/address.help', self::NAMESPACE, [], 'Hilfe: Adresse');

        return $this->window('address', [
            'known'    => $known,
            'state'    => $this->stateOf($known->address),
            'decision' => $decision,
            'target'   => $target,
            'token'    => $this->token([$known]),
        ]);
    }

    /** «Weiterleiten» in the window «Adresse». */
    #[Fetch, HttpMethod('POST')]
    protected function redirectAction(): FetchResponse
    {
        $known  = $this->posted()[0] ?? null;
        $target = DI::getRequest()->getPostParameter('target');
        if ($known === null) {
            return $this->notDecidable();
        }
        if (!is_string($target) || $this->targets()?->has($target) !== true) {
            return $this->fetchError('Diese Seite steht nicht in der Sitemap. Bitte ein anderes Ziel wählen.');
        }
        if ((new AddressDecisions())->save([$known->address => $target], $this->userName()) === []) {
            return $this->fetchError('Dieses Ziel führt selbst auf diese Adresse. Bitte ein anderes Ziel wählen.');
        }

        return $this->decided('«' . AddressPath::display($known->address) . '» wird weitergeleitet');
    }

    /** The window «Ziel wählen»: GET the list, POST the choice, which only fills the field of the window below. */
    #[Fetch, Csrf]
    protected function targetAction(): HtmlResponse|FetchResponse
    {
        $request = DI::getRequest();
        $targets = $this->targets();
        $origin  = WindowOrigin::of($request);
        if ($request->isPost()) {
            $target = $request->getPostParameter('target');
            if (!is_string($target) || $targets?->has($target) !== true) {
                return $this->fetchError('Diese Seite steht nicht in der Sitemap. Bitte ein anderes Ziel wählen.');
            }

            return $this->fetch()->setStatus('success')
                ->addCommand('replace-html', [
                    'target' => '#seo-address-target',
                    'html'   => (new TemplateRenderer(self::NAMESPACE))->partial('Seo/AddressCheckController/_target', ['target' => $target]),
                    'origin' => $origin,
                ])
                ->addCommand('close-window');
        }
        $definition = TargetPicker::definition();
        $addresses  = $targets?->all() ?? [];

        return $this->window('target', [
            'definition' => $definition,
            'picker'     => ListPicker::read(
                $definition,
                $request,
                static fn(ListState $state): ListState => $state,
                static fn(ListState $state): int => count(TargetPicker::apply($addresses, $state)),
                static fn(ListState $state, int $offset, int $limit): array => array_slice(TargetPicker::apply($addresses, $state), $offset, $limit),
            ),
            'action'     => self::BASE . '/target',
        ]);
    }

    /**
     * «Vorschlag übernehmen» for the ticked rows, each with its own proposal. A page form: its button
     * shares the checkboxes with «404 …», whose form opens a window.
     */
    #[Page, HttpMethod('POST'), Csrf]
    protected function acceptAction(): RedirectResponse
    {
        $request  = DI::getRequest();
        $keys     = $this->keys($request->getPostParameter('row'));
        $accepted = [];
        foreach ($this->deviations((new CheckStore())->load()) as $row) {
            if ($row->proposal !== null && in_array(AddressPath::key($row->address), $keys, true)) {
                $accepted[$row->address] = $row->proposal;
            }
        }
        if ($accepted !== []) {
            $accepted = (new AddressDecisions())->save($accepted, $this->userName());
        }
        $done = count($accepted);
        $left = count($keys) - $done;
        $this->messageService->pushFlashAfterRedirect($done === 0 ? 'error' : 'success', match (true) {
            $keys === [] => 'Keine Adresse angekreuzt',
            $done === 0  => 'Nichts übernommen: kein Vorschlag mehr für die angekreuzten Adressen',
            default      => ($done === 1 ? '1 Adresse wird' : $done . ' Adressen werden') . ' weitergeleitet' . ($left > 0 ? ', ' . $left . ' übersprungen' : ''),
        });

        // The search the list was in, read again as the list itself reads it.
        return $this->redirect(rtrim(self::BASE . '/list?' . ColumnChoice::apply(DeviationListing::definition())->readRequest($request)->query([]), '?'), 303);
    }

    /** The confirm behind «404 …»: one address from its window, or the ticked ones. */
    #[Fetch, HttpMethod('GET')]
    protected function confirmGoneAction(): HtmlResponse|FetchResponse
    {
        $known = $this->asked();

        return $known === [] ? $this->notDecidable() : $this->window('confirmGone', ['known' => $known, 'token' => $this->token($known)]);
    }

    #[Fetch, HttpMethod('POST')]
    protected function goneAction(): FetchResponse
    {
        $known = $this->posted();
        if ($known === []) {
            return $this->notDecidable();
        }
        (new AddressDecisions())->save(array_fill_keys(array_column($known, 'address'), null), $this->userName());

        return $this->decided(count($known) === 1 ? '«' . AddressPath::display($known[0]->address) . '» auf 404 gesetzt' : count($known) . ' Adressen auf 404 gesetzt');
    }

    /** The confirm behind «Entscheidung entfernen …». */
    #[Fetch, HttpMethod('GET')]
    protected function confirmRemoveAction(): HtmlResponse|FetchResponse
    {
        $known = $this->asked()[0] ?? null;

        return $known === null || (new AddressDecisions())->of($known->address) === null
            ? $this->notDecidable()
            : $this->window('confirmRemove', ['known' => $known, 'token' => $this->token([$known])]);
    }

    #[Fetch, HttpMethod('POST')]
    protected function removeAction(): FetchResponse
    {
        $known     = $this->posted()[0] ?? null;
        $decisions = new AddressDecisions();
        if ($known === null || $decisions->of($known->address) === null) {
            return $this->notDecidable();
        }
        $decisions->remove($known->address, $this->userName());

        return $this->decided('Entscheidung für «' . AddressPath::display($known->address) . '» entfernt');
    }

    /** @return list<DeviationRow> */
    private function deviations(?CheckResult $result): array
    {
        if ($result === null) {
            return [];
        }
        $decisions = new AddressDecisions();
        $targets   = $this->targets();
        $rows      = [];
        foreach ((new AddressStock())->all() as $known) {
            $state = $result->stateOf($known->address, $decisions);
            if ($state->isDeviation()) {
                $rows[] = new DeviationRow($known->address, $state, $known->lastListed, $state->needsDecision() ? $targets?->proposalFor($known->address) : null);
            }
        }

        return $rows;
    }

    /** Null while a source throws: the list stays readable, without proposals and without a target to pick. */
    private function targets(): ?RedirectTargets
    {
        try {
            return RedirectTargets::fromInstallation();
        } catch (SitemapSourceException $e) {
            error_log($e->getMessage());

            return null;
        }
    }

    private function stateOf(string $address): AddressState
    {
        return (new CheckStore())->load()?->stateOf($address, new AddressDecisions()) ?? AddressState::Unchecked;
    }

    /**
     * The addresses of the stock these keys name, those a person may decide about: without a page, or
     * decided before. A page that answers needs no redirect, it would never act.
     *
     * @param list<string> $keys
     * @return list<KnownAddress>
     */
    private function decidable(array $keys): array
    {
        $result    = (new CheckStore())->load();
        $decisions = new AddressDecisions();

        return array_values(array_filter((new AddressStock())->all(), static fn(KnownAddress $known): bool => in_array(AddressPath::key($known->address), $keys, true)
            && ($decisions->of($known->address) !== null || $result?->stateOf($known->address, $decisions)->needsDecision() === true)));
    }

    /** @return list<KnownAddress> what a window is opened for: `row`, one key or several */
    private function asked(): array
    {
        return $this->decidable($this->keys(DI::getRequest()->getGetParameter('row')));
    }

    /** @return list<KnownAddress> what a window posts; none when it was opened for other addresses */
    private function posted(): array
    {
        $request = DI::getRequest();
        $keys    = $this->keys($request->getPostParameter('row'));
        $token   = $request->getPostParameter('_token');

        return is_string($token) && DI::getCsrfService()->validateEntityToken($token, self::TOKEN, implode(',', $keys)) ? $this->decidable($keys) : [];
    }

    /** @param list<KnownAddress> $known in the order the window lists them */
    private function token(array $known): string
    {
        return DI::getCsrfService()->generateEntityToken(self::TOKEN, implode(',', array_map(static fn(KnownAddress $one): string => AddressPath::key($one->address), $known)));
    }

    /** @return list<string> */
    private function keys(mixed $row): array
    {
        return array_values(array_unique(array_filter((array) $row, is_string(...))));
    }

    private function notDecidable(): FetchResponse
    {
        return $this->fetchError('Hier ist nichts mehr zu entscheiden. Bitte die Liste neu laden.');
    }

    /** @param array<string, mixed> $context */
    private function window(string $template, array $context): HtmlResponse
    {
        $response = $this->html($context + ['origin' => WindowOrigin::of(DI::getRequest())]);
        $this->layoutManager->removeSection('main');
        $this->layoutManager->addPartials($template, 'Seo/AddressCheckController', self::NAMESPACE);

        return $response;
    }

    /** Closes the window that asked and the window «Adresse» under it, and reloads the list of either tab. */
    private function decided(string $flash): FetchResponse
    {
        $this->messageService->pushFlash('success', $flash);
        $response = $this->fetch()->setStatus('success')->addCommand('close-window');
        $origin   = WindowOrigin::of(DI::getRequest());
        if (str_starts_with($origin, 'window:')) {
            $response->addCommand('close-window', ['window' => substr($origin, strlen('window:'))]);
        }

        return $response
            ->addCommand('refresh-region', ['name' => DeviationListing::definition()->region()])
            ->addCommand('refresh-region', ['name' => DecidedListing::definition()->region()]);
    }

    private function userName(): string
    {
        return trim(DI::getAuthService()->getCurrentUser()->getUserName());
    }

    /**
     * What action cell and toolbar need, and the help — a page request only (HELP-003).
     *
     * @return array<string, mixed>
     */
    private function frame(?CheckResult $result, string $help, string $title): array
    {
        if (!ListDefinition::isFetch(DI::getRequest())) {
            $this->help->attach('Seo/AddressCheckController/' . $help . '.help', self::NAMESPACE, [], $title, toolbar: true);
        }

        return ['result' => $result, 'isLive' => LiveDoor::current()->isLive()];
    }
}
