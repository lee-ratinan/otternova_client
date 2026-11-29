<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * The announcements Otternova shows now at the top of every page of the admin layout
 * (partials/announcement_line), from LINK_INTERNAL_API v1/client/announcements, in the page's language
 */
class Announcements extends BaseController
{
    /**
     * GET admin/announcements: {announcements: [{public_id, message, link_url}]}; none when the API cannot be reached,
     * as the line is not worth an error
     * @return ResponseInterface
     */
    public function live(): ResponseInterface
    {
        [$code, $body] = $this->callApi('v1/client/announcements', ['lang' => $this->request->getLocale()]);
        $live = [];
        if ($code === 200 && ($body['status'] ?? '') === 'success') {
            foreach ((array) ($body['data']['announcements'] ?? []) as $row) {
                $live[] = [
                    'public_id' => (string) ($row['public_id'] ?? ''),
                    'message'   => (string) ($row['message'] ?? ''),
                    'link_url'  => (string) ($row['link_url'] ?? ''),
                ];
            }
        }

        return $this->response->setJSON(['announcements' => $live]);
    }
}
