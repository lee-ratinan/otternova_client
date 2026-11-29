<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CURLFile;
use RuntimeException;

/**
 * The announcement the session business shows on its own mart pages (the API's promotion, v1/client/promotion*): a
 * line at the top of the pages and/or a popup image of 700x500, in each language of its pages, from a start to an end
 * at most 90 days apart. One at a time: starting a new one deletes the old one, with its images, for good; one that
 * has ended is deleted by itself. Paid plans only (the API says so in options.allowed). Its owners and managers only
 * (the routes' manager filter, and the API). The times go to the API with their offset ("...Z"), from the viewer's
 * local time in scripts/promotion, and come back in UTC.
 */
class Promotion extends BaseController
{
    /** The fields of a save the API takes */
    private const SAVE_FIELDS = ['public_id', 'replace', 'starts_at', 'ends_at', 'link_url', 'lines'];

    /** The page, drawn and kept by scripts/promotion */
    public function index(): string
    {
        [$code, $body] = $this->callApi('v1/client/promotion', ['business_slug' => (string) currentBusinessSlug()]);
        if ($code !== 200 || ($body['status'] ?? '') !== 'success') {
            throw new RuntimeException((string) ($body['message'] ?? lang('Promotion.load-failed')));
        }
        $data = (array) ($body['data'] ?? []);

        return view('promotion/index', [
            'locale'      => $this->request->getLocale(),
            'slug'        => 'announcement',
            'page_title'  => lang('Promotion.page-title'),
            'breadcrumbs' => [base_url('admin/business/website') => lang('System.page.website')],
            'user'        => (array) session('user'),
            'data'        => $data,
            'planName'    => planName((string) ($data['options']['plan_code'] ?? '')),
            'urls'        => [
                'save'        => base_url('admin/business/announcement/save'),
                'imageUpload' => base_url('admin/business/announcement/image-upload'),
                'imageDelete' => base_url('admin/business/announcement/image-delete'),
                'delete'      => base_url('admin/business/announcement/delete'),
                'plans'       => base_url('admin/plans'),
                'mart'        => rtrim((string) getenv('LINK_MART'), '/') . '/' . rawurlencode((string) currentBusinessSlug()),
            ],
        ]);
    }

    /**
     * Start or change it through v1/client/promotion/save; the script posts JSON { public_id?, replace?, starts_at,
     * ends_at, link_url, lines: {code: text} }
     * @return ResponseInterface { success, message, data } or { success: false, message, errors } by the API's names
     */
    public function save(): ResponseInterface
    {
        $input = (array) ($this->request->getJSON(true) ?? []);

        return $this->relay('v1/client/promotion/save', array_intersect_key($input, array_flip(self::SAVE_FIELDS)), lang('Promotion.save-failed'));
    }

    /**
     * Upload the popup image of a language through v1/client/promotion/image-upload, multipart { language_code, image }
     * @return ResponseInterface As save()'s
     */
    public function imageUpload(): ResponseInterface
    {
        $file = $this->request->getFile('image');
        if (null === $file || ! $file->isValid()) {
            $tooLarge = null !== $file && in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);

            return $this->failed($tooLarge ? 413 : 422, ['message' => lang($tooLarge ? 'Promotion.image.too-large' : 'Promotion.image.choose')], lang('Promotion.image.failed'));
        }

        return $this->relay('v1/client/promotion/image-upload', [
            'language_code' => (string) $this->request->getPost('language_code'),
            'image'         => new CURLFile($file->getTempName(), $file->getMimeType(), $file->getClientName()),
        ], lang('Promotion.image.failed'), true);
    }

    /**
     * Remove the popup image of a language through v1/client/promotion/image-delete { language_code }
     * @return ResponseInterface As save()'s
     */
    public function imageDelete(): ResponseInterface
    {
        $input = (array) ($this->request->getJSON(true) ?? []);

        return $this->relay('v1/client/promotion/image-delete', ['language_code' => (string) ($input['language_code'] ?? '')], lang('Promotion.image.failed'));
    }

    /**
     * Delete it, with its images, through v1/client/promotion/delete { public_id }
     * @return ResponseInterface As save()'s
     */
    public function delete(): ResponseInterface
    {
        $input = (array) ($this->request->getJSON(true) ?? []);

        return $this->relay('v1/client/promotion/delete', ['public_id' => (string) ($input['public_id'] ?? '')], lang('Promotion.save-failed'));
    }

    /**
     * Call the API for the session business and answer the script
     * @param string $endpoint
     * @param array  $payload   Without business_slug
     * @param string $fallback  The message when the API gives none
     * @param bool   $multipart
     */
    private function relay(string $endpoint, array $payload, string $fallback, bool $multipart = false): ResponseInterface
    {
        [$code, $body] = $this->callApi($endpoint, ['business_slug' => (string) currentBusinessSlug()] + $payload, $multipart);
        if ($code !== 200 || ($body['status'] ?? '') !== 'success') {
            return $this->failed($code, $body, $fallback, (array) ($body['errors'] ?? []));
        }

        return $this->response->setJSON([
            'success'   => true,
            'message'   => $body['message'] ?? null,
            'data'      => (array) ($body['data'] ?? []),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * The script's answer to a failed API call
     * @param int    $code     HTTP status of the API call
     * @param array  $body     decoded API response
     * @param string $fallback message when the API gives none
     * @param array  $errors   field errors, by the API's names
     */
    private function failed(int $code, array $body, string $fallback, array $errors = []): ResponseInterface
    {
        return $this->response->setStatusCode($code === 200 || $code === 0 ? 502 : $code)->setJSON([
            'success'   => false,
            'message'   => $body['message'] ?? $fallback,
            'errors'    => $errors ?: null,
            'csrf_hash' => csrf_hash(),
        ]);
    }
}
