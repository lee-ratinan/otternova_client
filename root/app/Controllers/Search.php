<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * The search box at the top of every admin page: the orders, customers, products and services, staff and admin pages
 * of the session business that match what was typed. suggest() feeds the header's dropdown (scripts/search_suggest),
 * index() is the full results page it leads to (admin/search?q=).
 *
 * Orders, customers, products and services and staff are searched by LINK_INTERNAL_API in one call,
 * v1/client/search, across every store of the business; it answers products and services and staff to owners and
 * managers only, so they are not asked for anyone else. Admin pages are those of the sidebar the client's role
 * opens, matched here.
 *
 * Archived records (discontinued products and services, terminated staff) are left out unless archived=1.
 */
class Search extends BaseController
{
    /** the types, in the order a tie is shown in */
    public const TYPES = ['orders', 'customers', 'artifacts', 'staff', 'pages'];

    /** the types v1/client/search answers; admin pages are the sidebar's */
    private const API_TYPES = ['orders', 'customers', 'artifacts', 'staff'];

    /** what a query may start with to search one type only */
    private const PREFIXES = ['order:' => 'orders', 'customer:' => 'customers', 'item:' => 'artifacts', 'staff:' => 'staff', 'page:' => 'pages'];

    /** shortest query searched, in characters */
    public const MIN_LENGTH = 2;

    /** longest query sent on, in characters (the API cuts the search there too) */
    private const MAX_LENGTH = 100;

    /** results of each type in the dropdown */
    public const SUGGEST_LIMIT = 3;

    /** results of each type on the All tab of the page */
    public const ALL_LIMIT = 5;

    /** results a page on a type's own tab */
    public const PAGE_LENGTH = 25;

    /**
     * The full results page: ?q= the query, ?type= one of TYPES (none: all of them, ALL_LIMIT each), ?page= the
     * page of a type's tab, ?archived=1 archived records too
     */
    public function index(): string|RedirectResponse
    {
        if (null === currentBusinessSlug()) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        [$query, $only] = $this->query();
        $type     = in_array($only ?? (string) $this->request->getGet('type'), self::TYPES, true) ? ($only ?? (string) $this->request->getGet('type')) : null;
        $page     = max(1, (int) $this->request->getGet('page'));
        $archived = $this->archived();
        $results  = [];
        $exact    = null;
        $tooShort = mb_strlen($query) < self::MIN_LENGTH;
        if (! $tooShort) {
            // every type, so the other tabs still show their counts; a type's tab pages through it
            $length  = null === $type ? self::ALL_LIMIT : self::PAGE_LENGTH;
            $results = $this->search($this->allowedTypes(), $query, null === $type ? 0 : ($page - 1) * $length, $length, $archived);
            $exact = $this->exactMatch($results, $query);
        }
        return view('search/results', [
            'locale'     => $this->request->getLocale(),
            'slug'       => 'search',
            'page_title' => $tooShort ? lang('System.page.search') : lang('Search.page.title', [esc($query)]),
            'user'       => (array) session('user'),
            'query'      => $query,
            'rawQuery'   => trim((string) $this->request->getGet('q')),
            'searchQuery' => trim((string) $this->request->getGet('q')), // the header's search box keeps it
            'type'       => $type,
            'page'       => $page,
            'archived'   => $archived,
            'tooShort'   => $tooShort,
            'results'    => $results,
            'exact'      => $exact,
            'labels'     => $this->typeLabels(),
        ]);
    }

    /**
     * JSON for the header's dropdown: ?q= the query, ?archived=1 archived records too.
     * { query, too_short, total, exact: {title, url}|null, all_url, groups: [{type, label, total, failed, url, items}] }
     */
    public function suggest(): ResponseInterface
    {
        [$query, $only] = $this->query();
        $archived = $this->archived();
        $groups   = [];
        $results  = [];
        $tooShort = mb_strlen($query) < self::MIN_LENGTH;
        if (! $tooShort && null !== currentBusinessSlug()) {
            $types   = null === $only ? $this->allowedTypes() : array_values(array_intersect($this->allowedTypes(), [$only]));
            $results = $this->search($types, $query, 0, null === $only ? self::SUGGEST_LIMIT : self::PAGE_LENGTH, $archived);
        }
        $labels = $this->typeLabels();
        $total  = 0;
        foreach ($results as $type => $result) {
            if (0 === $result['total'] && ! $result['failed']) {
                continue;
            }
            $total   += $result['total'];
            $groups[] = [
                'type'   => $type,
                'label'  => $labels[$type],
                'total'  => $result['total'],
                'failed' => $result['failed'],
                'url'    => $this->pageUrl($query, $type, $archived),
                'items'  => $result['items'],
            ];
        }
        // the type with the best match first: an exact match, then one that starts with the query, then the order of TYPES
        usort($groups, fn (array $a, array $b) => [$this->bestScore($b['items'], $query), -array_search($b['type'], self::TYPES, true)]
            <=> [$this->bestScore($a['items'], $query), -array_search($a['type'], self::TYPES, true)]);
        $exact = $tooShort ? null : $this->exactMatch($results, $query);
        return $this->response->setHeader('Cache-Control', 'private, no-store')->setJSON([
            'query'     => $query,
            'too_short' => $tooShort,
            'total'     => $total,
            'exact'     => null === $exact ? null : ['title' => $exact['title'], 'url' => $exact['url']],
            'all_url'   => $this->pageUrl($query, null, $archived),
            'groups'    => $groups,
        ]);
    }

    /**
     * The query of ?q=, trimmed and cut to MAX_LENGTH, and the type a prefix (order:, customer:...) asks for
     * @return array{string, ?string}
     */
    private function query(): array
    {
        $query = trim((string) $this->request->getGet('q'));
        $only  = null;
        foreach (self::PREFIXES as $prefix => $type) {
            if (0 === stripos($query, $prefix)) {
                $only  = $type;
                $query = trim(substr($query, strlen($prefix)));
                break;
            }
        }
        return [mb_substr($query, 0, self::MAX_LENGTH), $only];
    }

    private function archived(): bool
    {
        return '1' === (string) $this->request->getGet('archived');
    }

    /**
     * The types the client's role may search: products and services and staff are for owners and managers only
     * @return list<string>
     */
    private function allowedTypes(): array
    {
        return array_values(array_filter(self::TYPES, static fn (string $type) => ! in_array($type, ['artifacts', 'staff'], true) || canManageBusiness()));
    }

    /** @return array<string, string> type => its name */
    private function typeLabels(): array
    {
        $labels = [];
        foreach (self::TYPES as $type) {
            $labels[$type] = lang('Search.type.' . $type);
        }
        return $labels;
    }

    /** admin/search with the query, a type's tab and the archived option */
    private function pageUrl(string $query, ?string $type, bool $archived): string
    {
        return base_url('admin/search') . '?' . http_build_query(array_filter(['q' => $query, 'type' => $type, 'archived' => $archived ? '1' : null]));
    }

    /**
     * The matches of each of $types, in the order of TYPES: orders, customers, products and services and staff from
     * one call to LINK_INTERNAL_API v1/client/search, which leaves out the types the client's role may not search;
     * admin pages from the sidebar. $start and $length apply to each type. When the call fails, each of its types is
     * marked failed and the admin pages are still shown.
     * @param list<string> $types
     * @return array<string, array{total: int, failed: bool, items: list<array{title: string, subtitle: string,
     *     meta: string, date: string, status: string, status_class: string, url: string, key: string}>}>
     */
    private function search(array $types, string $query, int $start, int $length, bool $archived): array
    {
        $results  = [];
        $apiTypes = array_values(array_intersect(self::TYPES, $types, self::API_TYPES));
        if ([] !== $apiTypes) {
            [$code, $body] = $this->callApi('v1/client/search', [
                'business_slug' => (string) currentBusinessSlug(),
                'query'         => $query,
                'types'         => $apiTypes,
                'start'         => $start,
                'length'        => $length,
                'archived'      => $archived,
            ]);
            $ok       = 200 === $code && 'success' === ($body['status'] ?? '');
            $answered = $ok ? (array) ($body['data']['types'] ?? []) : [];
            foreach ($apiTypes as $type) {
                if (! $ok) {
                    $results[$type] = ['total' => 0, 'failed' => true, 'items' => []];
                } elseif (isset($answered[$type])) {
                    $results[$type] = [
                        'total'  => (int) ($answered[$type]['total'] ?? 0),
                        'failed' => false,
                        'items'  => array_map(fn (array $row): array => $this->item($type, $row), array_values(array_filter((array) ($answered[$type]['rows'] ?? []), 'is_array'))),
                    ];
                } // else: the API leaves out what the role may not search
            }
        }
        if (in_array('pages', $types, true)) {
            $results['pages'] = $this->findPages($query, $length, $start);
        }
        return array_intersect_key(array_replace(array_flip(self::TYPES), $results), $results);
    }

    /** One row of v1/client/search as a result */
    private function item(string $type, array $row): array
    {
        $text = static fn (string $key): string => (string) ($row[$key] ?? '');
        switch ($type) {
            case 'orders':
                $status = $text('financial_status');
                $closed = '' !== $text('cancelled_at') ? 'cancelled' : ('' !== $text('no_show_at') ? 'no_show' : null);
                return [
                    'title'        => $text('order_number'),
                    'subtitle'     => implode(' · ', array_filter([$text('customer_name'), $text('telephone_number'), $text('email_address')])),
                    'meta'         => formatMoney($row['total_amount'] ?? null, $text('currency_code')),
                    'date'         => $text('created_at'),
                    'status'       => null === $closed ? (string) (lang('Sales.enum.financial_status')[$status] ?? $status) : (string) (lang('Sales.enum.order_status')[$closed] ?? $closed),
                    'status_class' => null === $closed ? (Sales::BADGES['financial_status'][$status] ?? 'bg-secondary') : Sales::BADGES['order_status'][$closed],
                    'url'          => base_url('admin/sales/order/' . rawurlencode($text('public_id'))),
                    'key'          => $text('order_number'),
                ];
            case 'customers':
                return [
                    'title'        => $text('customer_name'),
                    'subtitle'     => implode(' · ', array_filter([$text('email_address'), $text('telephone_number')])),
                    'meta'         => lang('Search.customer.orders', [(int) ($row['order_count'] ?? 0)]),
                    'date'         => $text('last_order_at'),
                    'status'       => '',
                    'status_class' => '',
                    'url'          => base_url('admin/customers/view/' . rawurlencode($text('public_id'))),
                    'key'          => $text('email_address'),
                ];
            case 'artifacts':
                $status = $text('artifact_status');
                return [
                    'title'        => $text('artifact_name'),
                    'subtitle'     => (string) (lang('Artifacts.enum.artifact_type')[$text('artifact_type')] ?? ''),
                    'meta'         => formatMoney($row['price_active_lowest'] ?? null, (string) (session('business')['business']['currency_code'] ?? '')),
                    'date'         => '',
                    'status'       => 'A' === $status ? '' : (string) (lang('Artifacts.enum.artifact_status')[$status] ?? $status),
                    'status_class' => 'D' === $status ? 'bg-dark' : 'bg-secondary',
                    'url'          => base_url('admin/artifacts/edit/' . rawurlencode($text('public_id'))),
                    'key'          => $text('artifact_name'),
                ];
            default: // staff
                $status = $text('client_status');
                return [
                    'title'        => $text('full_name'),
                    'subtitle'     => (string) (lang('BusinessClientLink.enum.client_role')[$text('client_role')] ?? ''),
                    'meta'         => '',
                    'date'         => '',
                    'status'       => 'T' === $status ? (string) (lang('BusinessClientLink.enum.client_status')[$status] ?? $status) : '',
                    'status_class' => 'bg-dark',
                    'url'          => base_url('admin/staff/edit/' . rawurlencode($text('uid'))),
                    'key'          => $text('full_name'),
                ];
        }
    }

    /** The admin pages of the sidebar that the client's role opens, matched on their name in the UI's language */
    private function findPages(string $query, int $length, int $start): array
    {
        $matches = [];
        foreach ($this->adminPages() as [$slug, $path, $section]) {
            $title = lang('System.page.' . $slug);
            if (! self::contains($title, $query) && ! self::contains(str_replace('-', ' ', $slug), $query)) {
                continue;
            }
            $matches[] = [
                'title'        => $title,
                'subtitle'     => null === $section ? '' : lang('System.page.' . $section),
                'meta'         => '',
                'date'         => '',
                'status'       => '',
                'status_class' => '',
                'url'          => base_url($path),
                'key'          => $title,
            ];
        }
        return $this->pageOf($matches, $query, $length, $start);
    }

    /**
     * The pages of _layout_admin's sidebar, each as [System.page key, path, System.page key of its section or null],
     * for the client's role as the sidebar shows them
     * @return list<array{string, string, ?string}>
     */
    private function adminPages(): array
    {
        $pages = [
            ['dashboard', 'admin/dashboard', null],
            ['sales', 'admin/sales', null],
            ['calendar', 'admin/calendar', 'sales'],
            ['customers', 'admin/customers', 'sales'],
            ['messages', 'admin/messages', 'sales'],
            ['reviews', 'admin/reviews', null],
            ['support', 'admin/support', null],
            ['public-profiles', 'admin/public-profiles', null],
            ['profile', 'admin/profile', null],
            ['notifications', 'admin/notifications', null],
        ];
        if (isBusinessOwner()) {
            array_push($pages,
                ['progress', 'admin/progress', null],
                ['revenue-report', 'admin/revenue-report', 'finance'],
                ['salary-and-commission', 'admin/salary-and-commission', 'finance'],
                ['plans', 'admin/plans', 'business'],
                ['employees', 'admin/employees', 'employees'],
            );
        }
        if (canManageBusiness()) {
            array_push($pages,
                ['business', 'admin/business', 'business'],
                ['stores', 'admin/business/stores', 'business'],
                ['resource-types', 'admin/business/resource-types', 'business'],
                ['resources', 'admin/business/resources', 'business'],
                ['payment-methods', 'admin/business/payment-methods', 'business'],
                ['shipping-methods', 'admin/business/shipping-methods', 'business'],
                ['discounts', 'admin/business/discounts', 'business'],
                ['order-numbers', 'admin/business/order-numbers', 'business'],
                ['commission', 'admin/business/commission', 'business'],
                ['social-media', 'admin/business/social-media', 'business'],
                ['tags', 'admin/business/tags', 'business'],
                ['website', 'admin/business/website', 'website'],
                ['webpages', 'admin/business/webpages', 'website'],
                ['announcement', 'admin/business/announcement', 'website'],
                ['staff', 'admin/staff', 'employees'],
                ['staff-attributes', 'admin/staff/attributes', 'employees'],
                ['artifacts', 'admin/artifacts', 'products-and-services'],
                ['sessions', 'admin/sessions', 'products-and-services'],
                ['artifact-categories', 'admin/artifacts/categories', 'products-and-services'],
                ['artifact-attributes', 'admin/artifacts/attributes', 'products-and-services'],
                ['traffic', 'admin/traffic', null],
            );
        }
        return $pages;
    }

    /**
     * The matches made here, best first (exact, then starts with, then contains; ties by name), cut to one page
     */
    private function pageOf(array $matches, string $query, int $length, int $start): array
    {
        usort($matches, static fn (array $a, array $b) => [self::score($b['title'], $query), $a['title']] <=> [self::score($a['title'], $query), $b['title']]);
        return ['total' => count($matches), 'failed' => false, 'items' => array_slice($matches, $start, $length)];
    }

    /** whether $text holds $query, case and width ignored */
    private static function contains(string $text, string $query): bool
    {
        return '' !== $query && str_contains(self::fold($text), self::fold($query));
    }

    /** lower case, full-width letters and digits as half-width */
    private static function fold(string $text): string
    {
        return mb_strtolower(mb_convert_kana($text, 'as', 'UTF-8'));
    }

    /** 3: the whole text is the query, 2: it starts with it, 1: a word starts with it, 0: it holds it elsewhere */
    private static function score(string $text, string $query): int
    {
        $text  = self::fold($text);
        $query = self::fold($query);
        return match (true) {
            $text === $query                                      => 3,
            str_starts_with($text, $query)                       => 2,
            str_contains($text, ' ' . $query)                    => 1,
            default                                              => 0,
        };
    }

    /** the best score of a group's items */
    private function bestScore(array $items, string $query): int
    {
        $best = 0;
        foreach ($items as $item) {
            $best = max($best, self::score($item['title'], $query), self::score($item['key'], $query));
        }
        return $best;
    }

    /**
     * The one record the query names exactly: an order by its number (with or without #, dashes, spaces or case),
     * or a customer by their email
     * @return array{title: string, url: string, type: string}|null
     */
    private function exactMatch(array $results, string $query): ?array
    {
        $code = static fn (string $value): string => strtolower((string) preg_replace('/[\s#-]+/', '', $value));
        foreach ($results['orders']['items'] ?? [] as $order) {
            if ('' !== $order['title'] && $code($order['title']) === $code($query)) {
                return ['title' => $order['title'], 'url' => $order['url'], 'type' => 'orders'];
            }
        }
        foreach ($results['customers']['items'] ?? [] as $customer) {
            if ('' !== $customer['key'] && 0 === strcasecmp($customer['key'], $query)) {
                return ['title' => $customer['title'], 'url' => $customer['url'], 'type' => 'customers'];
            }
        }
        return null;
    }
}
