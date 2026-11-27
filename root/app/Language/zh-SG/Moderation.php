<?php

/**
 * Otternova's review and moderation of the session business and its products and services, as the API gives it
 * (review_status, moderation_status, moderation_notice); see the partial partials/moderation_notice
 */
return [
    'title'           => [
        'F' => '已被 Otternova 标记',
        'P' => '等待重新审核',
        'B' => '已被 Otternova 封锁',
        'R' => '已被 Otternova 移除',
    ],
    // the banner's text, by what it is about and its state
    'body'            => [
        'artifact' => [
            'F' => 'Otternova 请您修改此产品或服务。它仍在销售中；保存修改后将重新送审。',
            'P' => '感谢您的修改。Otternova 将再次审核此产品或服务。',
            'B' => 'Otternova 已将此产品或服务下架。请按要求修改并保存：将重新审核，Otternova 解除封锁后即可重新上架。',
            'R' => 'Otternova 已永久移除此产品或服务。它不能再修改或销售；现有订单仍会照常处理。',
        ],
        'business' => [
            'F' => 'Otternova 请您修改业务资料。您的商店仍然营业；保存修改后将重新送审。',
            'P' => '感谢您的修改。Otternova 将再次审核您的业务。',
            'B' => 'Otternova 已关闭您在 OtterNovaMart 的商店。请按要求修改并保存业务资料：将重新审核，Otternova 解除封锁后即可开店。',
            'R' => 'Otternova 已将您的业务从 OtterNovaMart 永久移除。不能再开店或修改；现有订单仍会照常处理。',
        ],
    ],
    'pending-too'     => '您的修改正在等待重新审核。',
    'reason'          => '原因',
    'message'         => '来自 Otternova 的消息',
    'on'              => '于 {0}',
    // the list's badges
    'badge'           => [
        'F' => '已标记',
        'P' => '等待重新审核',
        'B' => '已封锁',
        'R' => '已移除',
    ],
    'column'          => '审核',
    'variant-blocked' => '已被 Otternova 封锁：在解除封锁前不能上架。',
    'variant-removed' => '已被 Otternova 移除：不能修改。',
    'status-blocked'  => '已被 Otternova 封锁：在解除封锁前不能设为启用。',
    'open-locked'     => 'Otternova 已封锁或移除此业务，因此无法开店。',
    // the line above every page, while the business is flagged, blocked, removed or awaiting re-review
    'strip'           => [
        'F' => 'Otternova 请您修改业务资料。',
        'P' => '您的业务修改正在等待重新审核。',
        'B' => '在 Otternova 解除封锁前，您在 OtterNovaMart 的商店将保持关闭。',
        'R' => '您的业务已从 OtterNovaMart 移除。',
    ],
    'strip-link'      => '查看您的业务',
    // reason_code
    'reason_code'     => [
        'PROHIBITED'            => '禁止或受限的物品',
        'MISLEADING'            => '误导或不准确的信息',
        'INTELLECTUAL_PROPERTY' => '知识产权问题',
        'AUDIENCE'              => '不适合其受众',
        'BUSINESS_TYPE'         => '与业务类型不符',
        'PRICING'               => '价格问题',
        'OTHER'                 => '其他',
    ],
];
