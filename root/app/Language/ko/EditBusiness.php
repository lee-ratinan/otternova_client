<?php
return [
    'form'          => [
        'title'    => '비즈니스 상세 정보',
        'subtitle' => '{0}의 상세 정보입니다. * 표시 항목은 필수입니다',
        'saved'    => '비즈니스가 저장되었습니다.',
        'failed'   => '비즈니스를 저장할 수 없습니다. 다시 시도해 주세요.',
    ],
    'help'          => [
        'business-slug' => '온라인 스토어 링크에 사용되는 비즈니스 식별자입니다. 소문자, 숫자, 하이픈을 사용하세요(예: otter-cafe 또는 คาเฟ่ออทเทอร์). 스토어 주소: {0}',
        'fixed'         => '비즈니스 생성 후에는 변경할 수 없습니다.',
    ],
    'slug-confirm'  => [
        'title'   => '비즈니스 URL 이름을 변경할까요?',
        'text'    => '스토어 URL이 {0}에서 {1}(으)로 즉시 변경됩니다. 이전 주소로 연결된 링크는 더 이상 작동하지 않습니다. 확인해 주세요!',
        'confirm' => '예, 변경합니다',
        'cancel'  => '취소',
    ],
    'managers-only' => '이 비즈니스의 소유자와 매니저만 비즈니스와 매장을 관리할 수 있습니다.',
    // whether the business shows on OtterNovaMart (partials/business_open, Admin::businessOpenPost()): owners only
    'open'          => [
        'title'         => 'OtterNovaMart 영업 상태',
        'subtitle'      => '고객이 스토어를 찾고 주문할 수 있는지 여부입니다. 소유자만 변경할 수 있습니다.',
        'state-open'    => '영업 중: 고객이 스토어를 찾고 주문할 수 있음',
        'state-closed'  => '영업 종료: 스토어가 숨겨짐',
        'help'          => '영업 종료 중에는 스토어가 검색에서 제외되고, 페이지에 아직 영업 전이라고 표시되며, 주문을 할 수 없습니다. 이미 접수된 주문은 계속 확인하고 결제할 수 있습니다.',
        'paid-warning'  => '유료 플랜을 이용 중입니다. 스토어를 닫아도 구독이 일시 중지되거나 연장되지 않으며, 같은 날짜에 갱신되고 평소대로 청구됩니다.',
        'view-shop'     => '스토어 보기',
        'opened'        => '스토어가 OtterNovaMart에서 영업 중입니다.',
        'closed'        => '스토어가 OtterNovaMart에서 영업 종료 상태입니다.',
        'failed'        => '스토어 영업 상태를 변경할 수 없습니다. 다시 시도해 주세요.',
        'confirm-close' => '스토어를 닫을까요? 다시 열 때까지 고객이 스토어를 찾거나 주문할 수 없습니다.',
        'confirm-yes'   => '예, 닫습니다',
        'confirm-no'    => '계속 영업',
        'owner-only'    => '이 비즈니스의 소유자만 스토어를 열거나 닫을 수 있습니다.',
        'website-needed'  => '스토어를 열기 전에 웹사이트를 설정하세요. 필수 항목 {1}개 중 {2}개 이상이 필요하며, 지금까지 {0}개가 입력되었습니다.',
        'website-missing' => '입력 필요: {0}.',
    ],
];
