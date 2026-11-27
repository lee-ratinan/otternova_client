<?php

/**
 * Otternova's review and moderation of the session business and its products and services, as the API gives it
 * (review_status, moderation_status, moderation_notice); see the partial partials/moderation_notice
 */
return [
    'title'           => [
        'F' => '已被 Otternova 標記',
        'P' => '等待重新審核',
        'B' => '已被 Otternova 封鎖',
        'R' => '已被 Otternova 移除',
    ],
    // the banner's text, by what it is about and its state
    'body'            => [
        'artifact' => [
            'F' => 'Otternova 請您修改此產品或服務。它仍在銷售中；儲存修改後將重新送審。',
            'P' => '感謝您的修改。Otternova 將再次審核此產品或服務。',
            'B' => 'Otternova 已將此產品或服務下架。請依要求修改並儲存：將重新審核，Otternova 解除封鎖後即可重新上架。',
            'R' => 'Otternova 已永久移除此產品或服務。它不能再修改或銷售；現有訂單仍會照常處理。',
        ],
        'business' => [
            'F' => 'Otternova 請您修改業務資料。您的商店仍然營業；儲存修改後將重新送審。',
            'P' => '感謝您的修改。Otternova 將再次審核您的業務。',
            'B' => 'Otternova 已關閉您在 OtterNovaMart 的商店。請依要求修改並儲存業務資料：將重新審核，Otternova 解除封鎖後即可開店。',
            'R' => 'Otternova 已將您的業務從 OtterNovaMart 永久移除。不能再開店或修改；現有訂單仍會照常處理。',
        ],
    ],
    'pending-too'     => '您的修改正在等待重新審核。',
    'reason'          => '原因',
    'message'         => '來自 Otternova 的訊息',
    'on'              => '於 {0}',
    // the list's badges
    'badge'           => [
        'F' => '已標記',
        'P' => '等待重新審核',
        'B' => '已封鎖',
        'R' => '已移除',
    ],
    'column'          => '審核',
    'variant-blocked' => '已被 Otternova 封鎖：在解除封鎖前不能上架。',
    'variant-removed' => '已被 Otternova 移除：不能修改。',
    'status-blocked'  => '已被 Otternova 封鎖：在解除封鎖前不能設為啟用。',
    'open-locked'     => 'Otternova 已封鎖或移除此業務，因此無法開店。',
    // the line above every page, while the business is flagged, blocked, removed or awaiting re-review
    'strip'           => [
        'F' => 'Otternova 請您修改業務資料。',
        'P' => '您的業務修改正在等待重新審核。',
        'B' => '在 Otternova 解除封鎖前，您在 OtterNovaMart 的商店將保持關閉。',
        'R' => '您的業務已從 OtterNovaMart 移除。',
    ],
    'strip-link'      => '查看您的業務',
    // reason_code
    'reason_code'     => [
        'PROHIBITED'            => '禁止或受限的物品',
        'MISLEADING'            => '誤導或不正確的資訊',
        'INTELLECTUAL_PROPERTY' => '智慧財產權問題',
        'AUDIENCE'              => '不適合其受眾',
        'BUSINESS_TYPE'         => '與業務類型不符',
        'PRICING'               => '價格問題',
        'OTHER'                 => '其他',
    ],
];
