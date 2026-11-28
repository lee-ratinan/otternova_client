<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * The session business's support tickets to Otternova, from LINK_INTERNAL_API v1/client/support/*: anyone working in
 * the business opens a ticket, sees every ticket of the business, replies on it and marks it resolved. Otternova
 * answers from otternova_admin; its replies are signed Otternova Support. Notifications are in-app only.
 */
class Support extends BaseController
{
    /** Bootstrap classes of each ticket_status */
    public const STATUS_BADGES = ['N' => 'bg-info', 'O' => 'bg-primary', 'W' => 'bg-warning text-dark', 'R' => 'bg-success', 'C' => 'bg-secondary'];

    /** support_ticket.category, in the order the form offers them */
    public const CATEGORIES = ['B', 'A', 'O', 'M', 'T', 'Q', 'F', 'X'];

    /** Config\SupportTicket of the API */
    public const SUBJECT_MAX = 200;
    public const MESSAGE_MAX = 5000;

    /**
     * The tickets (generic_list), the latest activity first, with a New ticket button
     */
    public function index(): string|RedirectResponse
    {
        if (null === currentBusinessSlug()) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        return view('generic_list', [
            'locale'     => $this->request->getLocale(),
            'slug'       => 'support',
            'user'       => (array) session('user'),
            'listConfig' => $this->listConfig(),
        ]);
    }

    /**
     * DataTables data of index(): one page from LINK_INTERNAL_API v1/client/support/tickets { business_slug, start,
     * length, search, filters: {status} }
     */
    public function data(): ResponseInterface
    {
        $config  = $this->listConfig();
        $params  = lb_request($this->request, $config);
        $search  = '';
        $filters = [];
        foreach ($params['filters'] as $filter) {
            if ('search' === $filter['def']['name']) {
                $search = trim((string) $filter['value']);
            } elseif ('status' === $filter['def']['name'] && isset(self::STATUS_BADGES[(string) $filter['value']])) {
                $filters['status'] = (string) $filter['value'];
            }
        }
        [$code, $body] = $this->callApi('v1/client/support/tickets', [
            'business_slug' => (string) currentBusinessSlug(),
            'start'         => $params['start'],
            'length'        => $params['length'],
            'search'        => $search,
            'filters'       => $filters,
        ]);
        if ($code !== 200 || ($body['status'] ?? '') !== 'success') {
            return $this->response->setJSON(lb_response($params['draw'], 0, 0, []) + [
                'error'     => $body['message'] ?? lang('Support.list.load-failed'),
                'csrf_hash' => csrf_hash(),
            ]);
        }
        $categories = (array) lang('Support.category');
        $rows       = [];
        foreach ((array) ($body['data']['rows'] ?? []) as $ticket) {
            $waiting = ($ticket['ticket_status'] ?? '') === 'W';
            $rows[]  = [
                'public_id'  => (string) ($ticket['public_id'] ?? ''),
                'subject'    => '<div class="' . ($waiting ? 'fw-bold' : 'fw-semibold') . '">' . esc((string) ($ticket['subject'] ?? '')) . '</div>'
                    . '<div class="small text-muted">' . esc((string) ($ticket['reference'] ?? '')) . ' · '
                    . esc((string) ($categories[$ticket['category'] ?? ''] ?? '')) . '</div>',
                'opened_by'  => (string) ($ticket['opened_by_name'] ?? ''),
                'created_at' => (string) ($ticket['created_at'] ?? ''),
                'updated_at' => (string) ($ticket['updated_at'] ?? ''),
                'status'     => (string) ($ticket['ticket_status'] ?? ''),
            ];
        }
        return $this->response->setJSON(lb_response(
            $params['draw'],
            (int) ($body['data']['records_total'] ?? 0),
            (int) ($body['data']['records_filtered'] ?? 0),
            lb_rows($rows, $config)
        ) + ['csrf_hash' => csrf_hash(), 'waiting_count' => (int) ($body['data']['waiting_count'] ?? 0)]);
    }

    /**
     * The form of a new ticket; scripts/support_view posts it to store()
     */
    public function create(): string|RedirectResponse
    {
        if (null === currentBusinessSlug()) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        return view('support/create', [
            'locale'      => $this->request->getLocale(),
            'slug'        => 'support',
            'page_title'  => lang('Support.create.title'),
            'breadcrumbs' => [base_url('admin/support') => lang('System.page.support')],
            'user'        => (array) session('user'),
            'categories'  => self::CATEGORIES,
        ]);
    }

    /**
     * Open the ticket through LINK_INTERNAL_API v1/client/support/ticket/create { business_slug, subject, category,
     * message, locale }, in the language the page is in. { success, message, errors, redirect, csrf_hash }
     */
    public function store(): ResponseInterface
    {
        [$code, $body] = $this->callApi('v1/client/support/ticket/create', [
            'business_slug' => (string) currentBusinessSlug(),
            'subject'       => $this->input('subject'),
            'category'      => $this->input('category'),
            'message'       => $this->input('message'),
            'locale'        => $this->request->getLocale(),
        ]);
        $ok       = $code === 201 && ($body['status'] ?? '') === 'success';
        $publicId = (string) ($body['data']['ticket']['public_id'] ?? '');
        return $this->response->setStatusCode($ok ? 200 : ($code < 300 ? 502 : $code))->setJSON([
            'success'   => $ok,
            'message'   => $body['message'] ?? ($ok ? '' : lang('Support.view.save-failed')),
            'errors'    => (array) ($body['errors'] ?? []),
            'redirect'  => $ok ? base_url('admin/support/view/' . rawurlencode($publicId)) : null,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * One ticket with its conversation, from LINK_INTERNAL_API v1/client/support/ticket { business_slug, public_id }
     * @param string $publicId support_ticket.public_id
     */
    public function ticket(string $publicId): string|RedirectResponse
    {
        if (null === currentBusinessSlug()) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        [$code, $body] = $this->callApi('v1/client/support/ticket', ['business_slug' => (string) currentBusinessSlug(), 'public_id' => $publicId]);
        if ($code !== 200 || ($body['status'] ?? '') !== 'success') {
            throw PageNotFoundException::forPageNotFound(lang('Support.view.not-found'));
        }
        $data   = (array) $body['data'];
        $ticket = (array) ($data['ticket'] ?? []);
        return view('support/view', [
            'locale'      => $this->request->getLocale(),
            'slug'        => 'support',
            'page_title'  => esc((string) ($ticket['subject'] ?? '')),
            'breadcrumbs' => [base_url('admin/support') => lang('System.page.support')],
            'user'        => (array) session('user'),
            'ticket'      => $ticket,
            'timeline'    => (array) ($data['timeline'] ?? []),
            'can_reply'   => (bool) ($data['can_reply'] ?? false),
            'badges'      => self::STATUS_BADGES,
        ]);
    }

    /**
     * Reply through LINK_INTERNAL_API v1/client/support/ticket/reply { business_slug, public_id, message }
     */
    public function reply(): ResponseInterface
    {
        return $this->relay('v1/client/support/ticket/reply', ['public_id' => $this->input('public_id'), 'message' => $this->input('message')]);
    }

    /**
     * Mark resolved through LINK_INTERNAL_API v1/client/support/ticket/resolve { business_slug, public_id }
     */
    public function resolve(): ResponseInterface
    {
        return $this->relay('v1/client/support/ticket/resolve', ['public_id' => $this->input('public_id')]);
    }

    /**
     * A field of the JSON body or the form, as a trimmed string
     */
    private function input(string $name): string
    {
        $value = $this->request->getJsonVar($name) ?? $this->request->getPost($name);
        return is_scalar($value) ? trim((string) $value) : '';
    }

    /**
     * The API's answer for the page's script: { success, message, errors, csrf_hash }, with the API's HTTP status
     */
    private function relay(string $endpoint, array $payload): ResponseInterface
    {
        [$code, $body] = $this->callApi($endpoint, ['business_slug' => (string) currentBusinessSlug()] + $payload);
        $ok = in_array($code, [200, 201], true) && ($body['status'] ?? '') === 'success';
        return $this->response->setStatusCode($ok ? 200 : ($code < 300 ? 502 : $code))->setJSON([
            'success'   => $ok,
            'message'   => $body['message'] ?? ($ok ? '' : lang('Support.view.save-failed')),
            'errors'    => (array) ($body['errors'] ?? []),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Table Builder config of index(): the API searches and filters, so DataTables' own search and ordering are off
     */
    private function listConfig(): array
    {
        $column   = static fn (string $data, array $more = []) => ['data' => $data, 'title' => lang('Support.column.' . $data),
            'orderable' => false, 'searchable' => false] + $more;
        $statuses = (array) lang('Support.status');
        $badges   = [];
        foreach (self::STATUS_BADGES as $code => $class) {
            $badges[$code] = ['label' => (string) ($statuses[$code] ?? $code), 'class' => $class];
        }
        return [
            'table_id'   => 'support-table',
            'title'      => lang('Support.list.title'),
            'subtitle'   => lang('Support.list.subtitle', [(string) currentBusinessName()]),
            'id_field'   => 'public_id',
            'urls'       => ['data' => base_url('admin/support/data'), 'create' => base_url('admin/support/create'),
                'edit' => base_url('admin/support/view/{public_id}')],
            'labels'     => ['add' => lang('Support.list.add'), 'edit' => lang('Support.list.open'), 'reset' => lang('Support.list.reset'),
                'all' => lang('Support.list.all')],
            'messages'   => ['loadFailed' => lang('Support.list.load-failed')],
            'columns'    => [
                $column('subject', ['type' => 'html']),
                $column('opened_by'),
                $column('created_at', ['type' => 'datetime', 'class' => 'text-nowrap']),
                $column('updated_at', ['type' => 'datetime', 'class' => 'text-nowrap']),
                $column('status', ['type' => 'badge', 'badges' => $badges, 'class' => 'text-nowrap']),
            ],
            'filters'    => [
                ['name' => 'status', 'type' => 'select', 'label' => lang('Support.filter.status'), 'options' => $statuses,
                    'attrs' => ['placeholder' => lang('Support.filter.all')], 'col' => 3],
                ['name' => 'search', 'type' => 'search', 'label' => lang('Support.filter.search'), 'placeholder' => lang('Support.filter.search-placeholder'), 'col' => 6],
            ],
            'order'      => [],
            'dt_options' => ['searching' => false, 'ordering' => false],
        ];
    }
}
