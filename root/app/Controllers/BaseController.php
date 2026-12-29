<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');

        $this->applyPreferredLanguage();
    }

    /** plan_code of the free plan */
    protected const FREE_PLAN = 'free';

    /**
     * Whether the session business is on a paid plan: the plan_code of v1/client/subscription/current is the free one
     * unless its subscription is active. When it cannot be read, the session business's own plan_code decides.
     */
    protected function isPaidPlan(): bool
    {
        [$code, $body] = $this->callApi('v1/client/subscription/current', ['business_slug' => (string) currentBusinessSlug()]);
        $plan = 200 === $code && 'success' === ($body['status'] ?? '') ? ($body['data']['plan_code'] ?? null) : null;
        if (null === $plan) {
            $business = session('business');
            $plan     = is_array($business) ? ($business['business']['plan_code'] ?? $business['plan_code'] ?? null) : null;
        }
        return '' !== (string) $plan && self::FREE_PLAN !== (string) $plan;
    }

    /**
     * POST to LINK_INTERNAL_API with the signed-in client's JWT and return [http status, decoded body]
     * @param bool $multipart true: sent as multipart/form-data (files as CURLFile), otherwise as JSON
     */
    protected function callApi(string $endpoint, array $payload, bool $multipart = false): array
    {
        try {
            $response = service('curlrequest')->post(getenv('LINK_INTERNAL_API') . $endpoint, [
                ($multipart ? 'multipart' : 'json') => $payload,
                'headers'     => [
                    'Accept'          => 'application/json',
                    'Accept-Language' => service('request')->getLocale(),
                    'Authorization'   => 'Bearer ' . session()->get('access_token'),
                ],
                'timeout'     => 15,
                'http_errors' => false,
            ]);
            $code = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);
            // a 404 without the API's own error body means the endpoint is missing, not the record
            if (! is_array($body) || $code >= 500 || ($code === 404 && ($body['status'] ?? '') !== 'error')) {
                log_message('error', 'LINK_INTERNAL_API ' . $endpoint . ' returned HTTP ' . $code);
                return [503, ['message' => lang('Login.error.service-unavailable')]];
            }
            return [$code, $body];
        } catch (Throwable $e) {
            log_message('error', 'LINK_INTERNAL_API ' . $endpoint . ' failed: ' . $e->getMessage());
            return [503, ['message' => lang('Login.error.service-unavailable')]];
        }
    }

    /**
     * GET a page (not JSON) from LINK_INTERNAL_API with the signed-in client's JWT, such as an invoice document
     * @return array{int, string, string} [http status, body, Content-Type]; 503 when the API could not be reached
     */
    protected function fetchApiPage(string $endpoint): array
    {
        try {
            $response = service('curlrequest')->get(getenv('LINK_INTERNAL_API') . $endpoint, [
                'headers'     => [
                    'Accept'          => 'text/html',
                    'Accept-Language' => service('request')->getLocale(),
                    'Authorization'   => 'Bearer ' . session()->get('access_token'),
                ],
                'timeout'     => 15,
                'http_errors' => false,
            ]);
            return [$response->getStatusCode(), (string) $response->getBody(), $response->getHeaderLine('Content-Type')];
        } catch (Throwable $e) {
            log_message('error', 'LINK_INTERNAL_API ' . $endpoint . ' failed: ' . $e->getMessage());
            return [503, '', ''];
        }
    }

    /**
     * The DataTables search and order of rows the API sent in full (e.g. storesData())
     * @param array    $rows   rows keyed by column data key
     * @param array    $params lb_request()
     * @param callable $text   fn(array $row, string $column): string, the text the client sees, to search and order by
     * @return array the matching rows, in order (not paged)
     */
    protected function searchAndOrder(array $rows, array $params, callable $text): array
    {
        $columns = array_column(array_filter($params['columns'], static fn (array $column) => $column['searchable']), 'data');
        if ('' !== $params['search']) {
            $needle = mb_strtolower($params['search']);
            $rows   = array_values(array_filter($rows, static function (array $row) use ($columns, $text, $needle) {
                foreach ($columns as $column) {
                    if (array_key_exists($column, $row) && str_contains(mb_strtolower($text($row, $column)), $needle)) {
                        return true;
                    }
                }
                return false;
            }));
        }
        foreach (array_reverse($params['order']) as [$column, $direction]) {
            // stable, so the earlier order columns win
            usort($rows, static function (array $a, array $b) use ($column, $direction, $text) {
                $cmp = strnatcasecmp($text($a, $column), $text($b, $column));
                return 'DESC' === $direction ? -$cmp : $cmp;
            });
        }
        return $rows;
    }

    /** websiteLanguages() of this request, fetched once */
    private ?array $websiteLanguages = null;

    /** websiteSettings() of this request: unset until fetched, then the data or null when the call failed */
    private array|null|false $websiteSettings = false;

    /**
     * The session business's website settings (the data of v1/client/website: languages, colors, logo, featured,
     * options), fetched once a request; null when there is no session business or the call fails
     */
    protected function websiteSettings(): ?array
    {
        if (false !== $this->websiteSettings) {
            return $this->websiteSettings;
        }
        $this->websiteSettings = null;
        $slug = (string) currentBusinessSlug();
        if ('' === $slug) {
            return null;
        }
        [$code, $body] = $this->callApi('v1/client/website', ['business_slug' => $slug]);
        if ($code === 200 && ($body['status'] ?? '') === 'success') {
            $this->websiteSettings = (array) ($body['data'] ?? []);
        }
        return $this->websiteSettings;
    }

    /**
     * The languages the session business's web pages are in (business_website_language, through
     * v1/client/website), the default first, as language_code => name of listLanguages(). The forms ask for the
     * translations of a business, store, product or service, category, option or resource type in these only, and
     * leave the translations out while there are none; an API failure counts as none, so the stored translations
     * are kept as they are.
     */
    protected function websiteLanguages(): array
    {
        if (null !== $this->websiteLanguages) {
            return $this->websiteLanguages;
        }
        $this->websiteLanguages = [];
        $settings = $this->websiteSettings();
        if (null === $settings) {
            return $this->websiteLanguages;
        }
        helper('list');
        $names = listLanguages();
        foreach ((array) ($settings['languages'] ?? []) as $language) {
            $languageCode = (string) ($language['language_code'] ?? '');
            if ('' !== $languageCode) {
                $this->websiteLanguages[$languageCode] = $names[$languageCode] ?? $languageCode;
            }
        }
        return $this->websiteLanguages;
    }

    /**
     * A store's name in $locale when it has one, from a store of v1/client/stores (or of the staff calls, which give
     * them the same way): translations is language_code => {store_name, store_address_line_1, ...}
     */
    protected static function storeName(array $store, string $locale): string
    {
        $name = (((array) ($store['translations'] ?? []))[$locale] ?? [])['store_name'] ?? null;
        return (string) (null === $name || '' === $name ? ($store['store_name'] ?? '') : $name);
    }

    /**
     * A failed API body with its translation errors renamed for the form: the API names them
     * translations.<language>, the form translation_<language>
     */
    protected function translationErrors(array $body): array
    {
        $errors = [];
        foreach ((array) ($body['errors'] ?? []) as $key => $message) {
            $errors[preg_replace('/^translations\./', 'translation_', (string) $key)] = $message;
        }
        $body['errors'] = $errors;
        return $body;
    }

    /**
     * Form response of a failed API call
     * @param int    $code     HTTP status of the API call
     * @param array  $body     decoded API response
     * @param string $fallback message when the API gives none
     */
    protected function saveFailed(int $code, array $body, string $fallback): ResponseInterface
    {
        // the API prefixes errors with their group (profile.status_emoji); the form only knows the field name
        $errors = [];
        foreach ((array) ($body['errors'] ?? []) as $key => $message) {
            $errors[preg_replace('/^.*\./', '', (string) $key)] = $message;
        }
        return $this->response->setStatusCode($code === 200 ? 422 : $code)->setJSON([
            'success'   => false,
            'message'   => $body['message'] ?? $fallback,
            'errors'    => $errors ?: null,
            'csrf_hash' => csrf_hash(), // keeps the form's token fresh when CSRF regenerates
        ]);
    }

    /**
     * A signed-in client sees the UI in client_master.preferred_language (kept in the session user from sign-in,
     * and updated when the profile is saved) instead of the browser's language, when the UI has that language.
     * Before sign-in, the language picked in the dropdown of _layout_public (the client_language cookie) comes first.
     */
    private function applyPreferredLanguage(): void
    {
        if (! $this->request instanceof IncomingRequest) {
            return;
        }
        $language = (string) (session('user')['preferred_language'] ?? '');
        $picked   = $this->request->getCookie('client_language');
        if (is_string($picked) && '' !== $picked && ('' === $language || ! hasActiveSession())) {
            $language = $picked;
        }
        if (! isset(listSupportedLanguages()[$language]) || ! in_array($language, config('App')->supportedLocales, true)) {
            return;
        }
        $this->request->setLocale($language);
        // lang() keeps the locale its shared service was created with, so it is told too
        service('language')->setLocale($language);
    }
}
