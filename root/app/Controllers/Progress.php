<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * The setup guide of a new business (admin/progress): the steps an owner takes to get the session business ready to
 * sell, in the order they build on each other, each with a link to its page and how far it has come. The page is a
 * shell, like the dashboard: each step is checked on its own through admin/progress/check/{step}, which reads the same
 * LINK_INTERNAL_API endpoint as the step's own page, so a slow or failing call holds back that step only.
 *
 * A step is required (the progress bar counts it) or optional (shown, never held against the business). Some steps
 * are for a plan only: the upgrade for the free plan, web pages and employees for a paid one. Shipping is not
 * applicable (NA) until the business sells a physical product, and then it is required.
 *
 * The business and website steps are made of several details; their checks also give each detail and whether it is
 * filled in ({ items: [{ label, done, optional }] }), which the page lists in a popup.
 *
 * Owners only (the routes' manager:owner filter), as several of the steps (plans, employees) are theirs alone.
 */
class Progress extends BaseController
{
    /** The phases of the guide, in order, and their steps */
    public const PHASES = [
        'business' => ['business', 'plans', 'website', 'stores', 'webpages'],
        'team'     => ['employees', 'staff-attributes', 'commission', 'staff'],
        'selling'  => ['payment-methods', 'resource-types', 'resources', 'order-numbers'],
        'catalog'  => ['artifact-attributes', 'artifact-categories', 'artifacts', 'sessions', 'shipping-methods'],
        'extras'   => ['social-media', 'tags', 'discounts'],
    ];

    /**
     * Each step: [its page, icon, required, the plans it is for: 'free', 'paid' or null for every plan]
     */
    public const STEPS = [
        'business'            => ['admin/business', 'bi-shop', true, null],
        'plans'               => ['admin/plans', 'bi-gem', false, 'free'],
        'stores'              => ['admin/business/stores', 'bi-geo-alt', true, null],
        'website'             => ['admin/business/website', 'bi-palette', true, null],
        'webpages'            => ['admin/business/webpages', 'bi-file-earmark-richtext', true, 'paid'],
        'employees'           => ['admin/employees', 'bi-person-plus', true, 'paid'],
        'staff-attributes'    => ['admin/staff/attributes', 'bi-card-checklist', false, null],
        'commission'          => ['admin/business/commission', 'bi-percent', false, null],
        'staff'               => ['admin/staff', 'bi-person-badge', true, null],
        'payment-methods'     => ['admin/business/payment-methods', 'bi-credit-card', true, null],
        'shipping-methods'    => ['admin/business/shipping-methods', 'bi-truck', false, null],
        'resource-types'      => ['admin/business/resource-types', 'bi-diagram-3', false, null],
        'resources'           => ['admin/business/resources', 'bi-door-open', false, null],
        'order-numbers'       => ['admin/business/order-numbers', 'bi-123', true, null],
        'artifact-attributes' => ['admin/artifacts/attributes', 'bi-sliders', false, null],
        'artifact-categories' => ['admin/artifacts/categories', 'bi-tags', true, null],
        'artifacts'           => ['admin/artifacts', 'bi-box', true, null],
        'sessions'            => ['admin/sessions', 'bi-people', false, null],
        'social-media'        => ['admin/business/social-media', 'bi-share', false, null],
        'tags'                => ['admin/business/tags', 'bi-hash', false, null],
        'discounts'           => ['admin/business/discounts', 'bi-ticket-perforated', false, null],
    ];

    /** The business details the guide asks for beyond what creating the business already needs */
    public const BUSINESS_DETAILS = ['business_description', 'business_mood_and_tone', 'contact_person_name',
        'contact_email_address', 'contact_phone_number', 'contact_address_line_1', 'contact_city', 'contact_postal_code'];

    /**
     * The website details the guide asks for: detail => required. The fonts, meta tags and main-page text are needed
     * in every language of the website; the featured products and services are only suggested.
     */
    public const WEBSITE_DETAILS = ['languages' => true, 'fonts' => true, 'meta' => true, 'hero' => true,
        'colors' => true, 'logo' => true, 'featured' => false];

    /**
     * How many of the website's required details must be filled in before the shop can open on OtterNovaMart
     * (Admin::business(), Admin::businessOpenPost())
     */
    public const WEBSITE_OPEN_MINIMUM = 5;

    /** The fields each language of the website needs, by detail */
    private const WEBSITE_LANGUAGE_FIELDS = [
        'fonts' => ['heading_font', 'default_font', 'nav_font'],
        'meta'  => ['meta_title', 'meta_description'],
        'hero'  => ['hero_headline', 'hero_paragraph'],
    ];

    /** The theme colours of the website */
    private const WEBSITE_COLORS = ['background_color', 'default_color', 'heading_color', 'accent_color', 'surface_color', 'contrast_color'];

    /**
     * A step's states: done, still to do, not done but optional, not applicable to the business (shipping with no
     * physical products), or not known as its page could not be read
     */
    public const DONE     = 'done';
    public const TODO     = 'todo';
    public const OPTIONAL = 'optional';
    public const NA       = 'na';

    /**
     * GET admin/progress: the steps of the business's plan, by phase, each a placeholder its script fills
     */
    public function index(): string
    {
        $paid  = $this->isPaidPlan();
        $steps = self::stepsFor($paid);
        $phases = [];
        foreach (self::PHASES as $phase => $names) {
            $shown = array_values(array_intersect($names, $steps));
            if ([] !== $shown) {
                $phases[$phase] = $shown;
            }
        }
        return view('progress/index', [
            'locale'       => $this->request->getLocale(),
            'slug'         => 'progress',
            'user'         => (array) (session('user') ?? []),
            'businessName' => (string) currentBusinessName(),
            'paid'         => $paid,
            'phases'       => $phases,
            'checkUrl'     => base_url('admin/progress/check/'),
        ]);
    }

    /**
     * POST admin/progress/check/{step}: { success, state, note, items, required, csrf_hash }, how far the step has
     * come; items, the details of the business and website steps (null for the others); required, whether the step is
     * required now (shipping is once there is a physical product); 404 for a step that is not in the guide
     */
    public function check(string $step): ResponseInterface
    {
        if (! isset(self::STEPS[$step])) {
            return $this->checkResponse(404, null, '');
        }
        [$ok, $state, $note, $items, $required] = match ($step) {
            'business'            => $this->business(),
            'plans'               => [true, self::OPTIONAL, lang('Progress.note.plans'), null, null],
            'stores'              => $this->counted('v1/client/stores', 'stores', 'stores'),
            'website'             => $this->website(),
            'webpages'            => $this->counted('v1/client/webpages', 'pages', 'webpages'),
            'employees'           => $this->employees(),
            'staff-attributes'    => $this->counted('v1/client/staff-attributes', 'attributes', 'staff-attributes'),
            'commission'          => $this->commission(),
            'staff'               => $this->staff(),
            'payment-methods'     => $this->counted('v1/client/payment-methods', 'payment_methods', 'payment-methods'),
            'shipping-methods'    => $this->shipping(),
            'resource-types'      => $this->counted('v1/client/resource-types', 'resource_types', 'resource-types'),
            'resources'           => $this->counted('v1/client/resources', 'resources', 'resources'),
            'order-numbers'       => $this->orderNumbers(),
            'artifact-attributes' => $this->counted('v1/client/artifact-attributes', 'attributes', 'artifact-attributes'),
            'artifact-categories' => $this->counted('v1/client/artifact-categories', 'categories', 'artifact-categories'),
            'artifacts'           => $this->artifacts(),
            'sessions'            => $this->counted('v1/client/sessions', 'sessions', 'sessions', ['period' => 'upcoming']),
            'social-media'        => $this->counted('v1/client/social-links', 'links', 'social-media'),
            'tags'                => $this->counted('v1/client/tags', 'tags', 'tags'),
            'discounts'           => $this->counted('v1/client/discounts', 'discounts', 'discounts'),
        };
        return $ok
            ? $this->checkResponse(200, $state, $note, $items, $required ?? self::STEPS[$step][2])
            : $this->checkResponse(502, null, $note);
    }

    /**
     * The steps of a free or paid business, in the guide's order
     * @return list<string>
     */
    public static function stepsFor(bool $paid): array
    {
        $order = array_merge(...array_values(self::PHASES));
        return array_values(array_filter($order, static function (string $step) use ($paid): bool {
            $for = self::STEPS[$step][3];
            return null === $for || ($paid ? 'paid' : 'free') === $for;
        }));
    }

    // --- the checks: [ok, state, note, items (or null), required now (or null for the step's own)] ----------------------------------------------------------------------------

    /**
     * A step done once its list has a row: [ok, state, "{n} …" or the empty note]
     */
    private function counted(string $endpoint, string $key, string $step, array $payload = [], ?bool $required = null): array
    {
        [$ok, $data, $error] = $this->fetch($endpoint, $payload);
        if (! $ok) {
            return [false, null, $error, null, null];
        }
        $count = count((array) ($data[$key] ?? []));
        if ($count > 0) {
            return [true, self::DONE, lang('Progress.count.' . $step, [$count]), null, $required];
        }
        return [true, ($required ?? self::STEPS[$step][2]) ? self::TODO : self::OPTIONAL, lang('Progress.empty.' . $step), null, $required];
    }

    /**
     * The business details beyond its name, filled in or not (BUSINESS_DETAILS), from v1/client/business/switch
     */
    private function business(): array
    {
        [$ok, $data, $error] = $this->fetch('v1/client/business/switch', []);
        $business = is_array($data['business']['business'] ?? null) ? $data['business']['business'] : (array) ($data['business'] ?? []);
        if (! $ok || [] === $business) {
            return [false, null, $error, null, null];
        }
        $items = array_map(static fn (string $name): array => [
            'label'    => lang('BusinessMaster.fields.' . $name),
            'done'     => '' !== trim((string) ($business[$name] ?? '')),
            'optional' => false,
        ], self::BUSINESS_DETAILS);
        return self::details($items);
    }

    /**
     * The website details (WEBSITE_DETAILS), from v1/client/website: a language at least; the fonts, meta tags and
     * main-page text in every language; every theme colour; the logo; and something featured on the main page
     */
    private function website(): array
    {
        [$ok, $data, $error] = $this->fetch('v1/client/website', []);
        if (! $ok) {
            return [false, null, $error, null, null];
        }
        return self::details(self::websiteDetails($data));
    }

    /**
     * The website details (WEBSITE_DETAILS) of the website settings (the data of v1/client/website), each with
     * whether it is filled in
     * @return list<array{label: string, done: bool, optional: bool}>
     */
    public static function websiteDetails(array $data): array
    {
        $filled    = static fn (array $row, array $fields): bool => [] === array_filter($fields, static fn (string $field): bool => '' === trim((string) ($row[$field] ?? '')));
        $languages = array_values(array_filter((array) ($data['languages'] ?? []), 'is_array'));
        $everyLanguage = static fn (array $fields): bool => [] !== $languages
            && [] === array_filter($languages, static fn (array $language): bool => ! $filled($language, $fields));
        $done = [
            'languages' => [] !== $languages,
            'fonts'     => $everyLanguage(self::WEBSITE_LANGUAGE_FIELDS['fonts']),
            'meta'      => $everyLanguage(self::WEBSITE_LANGUAGE_FIELDS['meta']),
            'hero'      => $everyLanguage(self::WEBSITE_LANGUAGE_FIELDS['hero']),
            'colors'    => $filled((array) ($data['colors'] ?? []), self::WEBSITE_COLORS),
            'logo'      => ! empty($data['logo']),
            'featured'  => [] !== array_filter((array) ($data['featured'] ?? []), static fn ($section): bool => [] !== (array) $section),
        ];
        $items = [];
        foreach (self::WEBSITE_DETAILS as $detail => $required) {
            $items[] = ['label' => lang('Progress.detail.website.' . $detail), 'done' => $done[$detail], 'optional' => ! $required];
        }
        return $items;
    }

    /**
     * Whether the website is ready for the shop to open on OtterNovaMart: { filled, total, minimum, ready, missing },
     * the required details filled in and in all, and the labels of the required ones still to fill in
     * @param list<array{label: string, done: bool, optional: bool}> $items websiteDetails()
     */
    public static function websiteReadiness(array $items): array
    {
        $required = array_values(array_filter($items, static fn (array $item): bool => ! $item['optional']));
        $filled   = count(array_filter($required, static fn (array $item): bool => $item['done']));
        return [
            'filled'  => $filled,
            'total'   => count($required),
            'minimum' => min(self::WEBSITE_OPEN_MINIMUM, count($required)),
            'ready'   => $filled >= min(self::WEBSITE_OPEN_MINIMUM, count($required)),
            'missing' => array_values(array_map(static fn (array $item): string => $item['label'],
                array_filter($required, static fn (array $item): bool => ! $item['done']))),
        ];
    }

    /**
     * A step made of details: done once its required details are filled in; the note counts them
     * @param list<array{label: string, done: bool, optional: bool}> $items
     */
    private static function details(array $items): array
    {
        $required = array_filter($items, static fn (array $item): bool => ! $item['optional']);
        $filled   = count(array_filter($required, static fn (array $item): bool => $item['done']));
        return [true, $filled === count($required) ? self::DONE : self::TODO,
            lang('Progress.note.business', [$filled, count($required)]), $items, null];
    }

    /**
     * Shipping is not applicable until the business sells a physical product (artifact_type P), and required once it
     * does, from v1/client/artifacts and then v1/client/shipping-methods
     */
    private function shipping(): array
    {
        [$ok, $data, $error] = $this->fetch('v1/client/artifacts', ['filters' => (object) []]);
        if (! $ok) {
            return [false, null, $error, null, null];
        }
        $products = array_filter((array) ($data['artifacts'] ?? []), static fn ($artifact): bool => 'P' === ($artifact['artifact_type'] ?? ''));
        if ([] === $products) {
            return [true, self::NA, lang('Progress.shipping-na'), null, false];
        }
        return $this->counted('v1/client/shipping-methods', 'shipping_methods', 'shipping-methods', [], true);
    }

    /**
     * Someone other than the owner works in the business, from v1/client/employees; terminated people do not count
     */
    private function employees(): array
    {
        [$ok, $data, $error] = $this->fetch('v1/client/employees', []);
        if (! $ok) {
            return [false, null, $error, null, null];
        }
        $me     = (string) (session('user')['uid'] ?? '');
        $others = array_filter((array) ($data['employees'] ?? []), static fn (array $employee): bool => (string) ($employee['uid'] ?? '') !== $me
            && 'T' !== ($employee['client_status'] ?? ''));
        return [] === $others
            ? [true, self::TODO, lang('Progress.empty.employees'), null, null]
            : [true, self::DONE, lang('Progress.count.employees', [count($others)]), null, null];
    }

    /**
     * Commission is optional: done when it is paid, otherwise off (fine for a business that pays none), from
     * v1/client/commission-policy
     */
    private function commission(): array
    {
        [$ok, $data, $error] = $this->fetch('v1/client/commission-policy', []);
        if (! $ok) {
            return [false, null, $error, null, null];
        }
        return 'A' === ($data['commission']['commission_status'] ?? null)
            ? [true, self::DONE, lang('Progress.note.commission-on'), null, null]
            : [true, self::OPTIONAL, lang('Progress.note.commission-off'), null, null];
    }

    /**
     * Every active person works at a store and has a salary, from v1/client/staff; the people with no services are
     * told, as some (a cashier) have none
     */
    private function staff(): array
    {
        [$ok, $data, $error] = $this->fetch('v1/client/staff', []);
        if (! $ok) {
            return [false, null, $error, null, null];
        }
        $people = array_filter((array) ($data['staff'] ?? []), static fn (array $person): bool => 'T' !== ($person['client_status'] ?? ''));
        if ([] === $people) {
            return [true, self::TODO, lang('Progress.empty.staff'), null, null];
        }
        $noStore    = count(array_filter($people, static fn (array $person): bool => (int) ($person['store_count'] ?? 0) < 1));
        $noSalary   = count(array_filter($people, static fn (array $person): bool => null === ($person['salary_amount'] ?? null)));
        $noServices = count(array_filter($people, static fn (array $person): bool => (int) ($person['service_count'] ?? 0) < 1));
        $missing    = [];
        if ($noStore > 0) {
            $missing[] = lang('Progress.staff.no-store', [$noStore]);
        }
        if ($noSalary > 0) {
            $missing[] = lang('Progress.staff.no-salary', [$noSalary]);
        }
        if ($noServices > 0) {
            $missing[] = lang('Progress.staff.no-services', [$noServices]);
        }
        $note = [] === $missing ? lang('Progress.count.staff', [count($people)]) : implode(' · ', $missing);
        return [true, 0 === $noStore && 0 === $noSalary ? self::DONE : self::TODO, $note, null, null];
    }

    /**
     * The order numbers have a prefix, and the next one is shown, from v1/client/order-numbers
     */
    private function orderNumbers(): array
    {
        [$ok, $data, $error] = $this->fetch('v1/client/order-numbers', []);
        if (! $ok) {
            return [false, null, $error, null, null];
        }
        $next = (string) ($data['next'] ?? '');
        return '' !== trim((string) ($data['order_numbers']['order_prefix'] ?? ''))
            ? [true, self::DONE, lang('Progress.note.order-numbers', [$next]), null, null]
            : [true, self::TODO, lang('Progress.empty.order-numbers'), null, null];
    }

    /**
     * The products and services, counted apart, from v1/client/artifacts
     */
    private function artifacts(): array
    {
        [$ok, $data, $error] = $this->fetch('v1/client/artifacts', ['filters' => (object) []]);
        if (! $ok) {
            return [false, null, $error, null, null];
        }
        $artifacts = (array) ($data['artifacts'] ?? []);
        if ([] === $artifacts) {
            return [true, self::TODO, lang('Progress.empty.artifacts'), null, null];
        }
        $services = count(array_filter($artifacts, static fn (array $artifact): bool => 'S' === ($artifact['artifact_type'] ?? '')));
        return [true, self::DONE, lang('Progress.count.artifacts', [count($artifacts) - $services, $services]), null, null];
    }

    // --- helpers --------------------------------------------------------------------------------------------------

    /**
     * An API call for the session business: [ok, data, error message]
     * @return array{bool, array, string}
     */
    private function fetch(string $endpoint, array $payload): array
    {
        [$code, $body] = $this->callApi($endpoint, ['business_slug' => (string) currentBusinessSlug()] + $payload);
        $ok = $code === 200 && ($body['status'] ?? '') === 'success';
        return [$ok, $ok ? (array) ($body['data'] ?? []) : [], (string) ($body['message'] ?? lang('Progress.load-failed'))];
    }

    private function checkResponse(int $code, ?string $state, string $note, ?array $items = null, bool $required = false): ResponseInterface
    {
        return $this->response->setStatusCode($code)->setJSON([
            'success'   => 200 === $code,
            'state'     => $state,
            'note'      => $note,
            'items'     => $items,
            'required'  => $required,
            'message'   => 200 === $code ? '' : ('' === $note ? lang('Progress.load-failed') : $note),
            'csrf_hash' => csrf_hash(),
        ]);
    }
}
