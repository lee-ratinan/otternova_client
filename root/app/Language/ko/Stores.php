<?php
return [
    'list'              => [
        'title'       => '매장',
        'subtitle'    => '{0}의 매장: 오프라인 지점과 온라인 스토어.',
        'add'         => '새 매장 추가',
        'load-failed' => '매장을 불러올 수 없습니다. 다시 시도해 주세요.',
        'limit-reached' => '{1} 플랜에서는 매장을 최대 {0}개까지 둘 수 있습니다. 더 추가하려면 플랜을 업그레이드해 주세요.',
        'column'      => [
            'store_name'         => '매장',
            'store_type'         => '유형',
            'store_phone_number' => '전화번호',
            'location'           => '위치',
        ],
    ],
    'form'              => [
        'create-title' => '매장 추가',
        'edit-title'   => '매장 수정',
        'subtitle'    => '{0}의 매장입니다. * 표시 항목은 필수입니다',
        'saved'        => '매장이 저장되었습니다.',
        'created'      => '매장이 생성되었습니다.',
        'failed'       => '매장을 저장할 수 없습니다. 다시 시도해 주세요.',
        'not-found'    => '매장을 찾을 수 없습니다.',
    ],
    'heading'           => [
        'store'        => '매장',
        'address'      => '주소',
        'receipt'      => '영수증',
        'translation'  => '{0}',
    ],
    'help'              => [
        'store-type'     => '온라인 스토어에는 주소가 없습니다.',
        'store-timezone' => '매장의 영업시간은 이 시간대 기준입니다.',
        'translation-name' => '이 언어로 주소를 저장하려면 필요합니다.',
        'receipt-format' => '이 매장 영수증 프린터의 용지입니다. 프린터가 없으면 비워 두세요. 그러면 이 매장에서는 영수증이 인쇄되지 않습니다.',
        'receipt-footer' => '모든 영수증 하단에 인쇄됩니다(예: 감사 인사, 반품 정책).',
        'google-maps-url' => '선택 항목입니다. Google 지도에서 매장을 열고 공유를 선택한 후 링크(https://maps.app.goo.gl/...)를 복사하세요. 스토어 문의하기 페이지의 "Google 지도에서 열기" 버튼에 사용되며, 없으면 버튼이 Google 지도에서 주소를 검색합니다.',
    ],
    'hours-link'        => [
        'title' => '영업시간',
        'text'  => '이 매장의 기본 주간 영업시간과 휴무일 또는 특별 영업시간입니다.',
        'open'  => '영업시간 설정',
    ],
    'translation'       => [
        'store_name'           => '매장명',
        'store_address_line_1' => '주소 1',
        'store_address_line_2' => '주소 2',
        'store_city'           => '시/군/구',
        'receipt_footer'       => '영수증 하단 문구',
    ],
    'receipt'           => [
        'no-printer' => '프린터 없음',
    ],
];
