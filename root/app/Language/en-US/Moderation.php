<?php

/**
 * Otternova's review and moderation of the session business and its products and services, as the API gives it
 * (review_status, moderation_status, moderation_notice); see the partial partials/moderation_notice
 */
return [
    'title'           => [
        'F' => 'Flagged by Otternova',
        'P' => 'Awaiting re-review',
        'B' => 'Blocked by Otternova',
        'R' => 'Removed by Otternova',
    ],
    // the banner's text, by what it is about and its state
    'body'            => [
        'artifact' => [
            'F' => 'Otternova has asked you to change this product or service. It stays on sale; saving your changes sends it back for review.',
            'P' => 'Thank you for your changes. Otternova will review this product or service again.',
            'B' => 'Otternova has taken this product or service off sale. Fix what was asked and save it: it is reviewed again, and it can go on sale once Otternova unblocks it.',
            'R' => 'Otternova has removed this product or service for good. It can no longer be changed or sold; existing orders are still honoured.',
        ],
        'business' => [
            'F' => 'Otternova has asked you to change your business details. Your shop stays open; saving your changes sends them back for review.',
            'P' => 'Thank you for your changes. Otternova will review your business again.',
            'B' => 'Otternova has closed your shop on OtterNovaMart. Fix what was asked and save your business details: they are reviewed again, and you can open the shop once Otternova unblocks it.',
            'R' => 'Otternova has removed your business from OtterNovaMart for good. It cannot be opened or changed; existing orders are still honoured.',
        ],
    ],
    'pending-too'     => 'Your changes are awaiting re-review.',
    'reason'          => 'Reason',
    'message'         => 'Message from Otternova',
    'on'              => 'On {0}',
    // the list's badges
    'badge'           => [
        'F' => 'Flagged',
        'P' => 'Awaiting re-review',
        'B' => 'Blocked',
        'R' => 'Removed',
    ],
    'column'          => 'Review',
    'variant-blocked' => 'Blocked by Otternova: it cannot be put on sale until Otternova unblocks it.',
    'variant-removed' => 'Removed by Otternova: it cannot be changed.',
    'status-blocked'  => 'Blocked by Otternova: it cannot be made active until Otternova unblocks it.',
    'open-locked'     => 'Otternova has blocked or removed this business, so its shop cannot be opened.',
    // the line above every page, while the business is flagged, blocked, removed or awaiting re-review
    'strip'           => [
        'F' => 'Otternova has asked you to change your business details.',
        'P' => 'Your business changes are awaiting re-review.',
        'B' => 'Your shop is closed on OtterNovaMart until Otternova unblocks it.',
        'R' => 'Your business has been removed from OtterNovaMart.',
    ],
    'strip-link'      => 'See your business',
    // reason_code
    'reason_code'     => [
        'PROHIBITED'            => 'Prohibited or restricted item',
        'MISLEADING'            => 'Misleading or inaccurate information',
        'INTELLECTUAL_PROPERTY' => 'Intellectual property concern',
        'AUDIENCE'              => 'Not suitable for its audience',
        'BUSINESS_TYPE'         => 'Does not match the business type',
        'PRICING'               => 'Pricing concern',
        'OTHER'                 => 'Other',
    ],
];
