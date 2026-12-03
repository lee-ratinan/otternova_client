<?php

/**
 * Otternova's review and moderation of the session business and its products and services, as the API gives it
 * (review_status, moderation_status, moderation_notice); see the partial partials/moderation_notice
 */
return [
    'title'           => [
        'F' => 'Otternova 경고',
        'P' => '재검토 대기 중',
        'B' => 'Otternova에서 차단됨',
        'R' => 'Otternova에서 삭제됨',
    ],
    // the banner's text, by what it is about and its state
    'body'            => [
        'artifact' => [
            'F' => 'Otternova에서 이 상품 또는 서비스의 수정을 요청했습니다. 판매는 계속되며, 변경 사항을 저장하면 다시 검토됩니다.',
            'P' => '수정해 주셔서 감사합니다. Otternova에서 이 상품 또는 서비스를 다시 검토합니다.',
            'B' => 'Otternova에서 이 상품 또는 서비스의 판매를 중지했습니다. 요청된 사항을 수정하고 저장하면 다시 검토되며, Otternova에서 차단을 해제하면 판매할 수 있습니다.',
            'R' => 'Otternova에서 이 상품 또는 서비스를 영구 삭제했습니다. 더 이상 수정하거나 판매할 수 없으며, 기존 주문은 계속 처리됩니다.',
        ],
        'business' => [
            'F' => 'Otternova에서 비즈니스 정보의 수정을 요청했습니다. 스토어는 계속 영업하며, 변경 사항을 저장하면 다시 검토됩니다.',
            'P' => '수정해 주셔서 감사합니다. Otternova에서 비즈니스를 다시 검토합니다.',
            'B' => 'Otternova에서 OtterNovaMart의 스토어를 닫았습니다. 요청된 사항을 수정하고 비즈니스 정보를 저장하면 다시 검토되며, Otternova에서 차단을 해제하면 스토어를 열 수 있습니다.',
            'R' => 'Otternova에서 비즈니스를 OtterNovaMart에서 영구 삭제했습니다. 열거나 수정할 수 없으며, 기존 주문은 계속 처리됩니다.',
        ],
    ],
    'pending-too'     => '변경 사항이 재검토 대기 중입니다.',
    'reason'          => '사유',
    'message'         => 'Otternova의 메시지',
    'on'              => '{0}',
    // the list's badges
    'badge'           => [
        'F' => '경고',
        'P' => '재검토 대기 중',
        'B' => '차단됨',
        'R' => '삭제됨',
    ],
    'column'          => '검토',
    'variant-blocked' => 'Otternova에서 차단함: Otternova에서 차단을 해제할 때까지 판매할 수 없습니다.',
    'variant-removed' => 'Otternova에서 삭제함: 수정할 수 없습니다.',
    'status-blocked'  => 'Otternova에서 차단함: Otternova에서 차단을 해제할 때까지 활성화할 수 없습니다.',
    'open-locked'     => 'Otternova에서 이 비즈니스를 차단하거나 삭제했으므로 스토어를 열 수 없습니다.',
    // the line above every page, while the business is flagged, blocked, removed or awaiting re-review
    'strip'           => [
        'F' => 'Otternova에서 비즈니스 정보의 수정을 요청했습니다.',
        'P' => '비즈니스 변경 사항이 재검토 대기 중입니다.',
        'B' => 'Otternova에서 차단을 해제할 때까지 OtterNovaMart의 스토어가 닫혀 있습니다.',
        'R' => '비즈니스가 OtterNovaMart에서 삭제되었습니다.',
    ],
    'strip-link'      => '비즈니스 보기',
    // reason_code
    'reason_code'     => [
        'PROHIBITED'            => '금지 또는 제한 품목',
        'MISLEADING'            => '오해의 소지가 있거나 부정확한 정보',
        'INTELLECTUAL_PROPERTY' => '지식재산권 문제',
        'AUDIENCE'              => '대상 고객에게 적합하지 않음',
        'BUSINESS_TYPE'         => '비즈니스 유형과 맞지 않음',
        'PRICING'               => '가격 문제',
        'OTHER'                 => '기타',
    ],
];
