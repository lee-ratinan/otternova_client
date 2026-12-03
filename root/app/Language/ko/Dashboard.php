<?php
return [
    'greeting'    => [
        // the dashboard's heading: the viewer's browser picks a bucket by its own clock and day, then one at random
        'morning'   => [
            'Good morning, {0}! Coffee first, dashboard second.',
            'Rise and shine, {0}. Let’s see what’s on the docket.',
        ],
        'afternoon' => [
            'Good afternoon, {0}. Hope your day is going smoothly.',
            'Afternoon, {0}! Ready to tackle the rest of the day?',
        ],
        'evening'   => [
            'Good evening, {0}. Burning the midnight oil, or just wrapping up?',
        ],
        'late'      => [
            'Look who’s up late! What are we working on tonight, {0}?',
        ],
        'monday'    => [
            'Happy Monday, {0}! Deep breaths—you’ve got this.',
        ],
        'friday'    => [
            'Happy Friday, {0}! Let’s wrap this week up in style.',
        ],
        'weekend'   => [
            'Working on a weekend, {0}? Now that’s dedication.',
        ],
        'generic'   => [
            'Welcome back, {0}. Let’s get things done.',
            'Ready to make things happen, {0}?',
            'Let’s crush some goals today, {0}.',
        ],
    ],
    'birthday'    => [
        'title' => '{0}님, 생일 축하드립니다!',
        'note'  => '멋진 하루와 행복한 한 해가 되시길 바랍니다.',
    ],
    'subtitle'    => '오늘 {0}의 현황입니다.',
    'no-business' => '아직 소속된 비즈니스가 없습니다. 비즈니스를 만들어 시작하세요.',
    'role'        => ['O' => '소유자', 'M' => '매니저', 'E' => '직원'],
    'action'      => [
        'create-business' => '비즈니스 만들기',
        'new-order'       => '새 주문',
        'my-calendar'     => '내 캘린더',
        'new-session'     => '새 세션',
        'staff'           => '직원',
        'revenue'         => '매출 보고서',
        'payroll'         => '급여 및 커미션',
    ],
    'widget'      => [
        'revenue'      => '매출',
        'today'        => '오늘',
        'orders'       => '주문',
        'traffic'      => '웹사이트 트래픽',
        'reviews'      => '리뷰',
        'subscription' => '구독',
    ],
    'view-all'    => '모두 보기',
    'loading'     => '불러오는 중…',
    'load-failed' => '불러올 수 없습니다. 다시 시도해 주세요.',
    'retry'       => '다시 시도',
    'more'        => '외 {0}건',
    'today'       => [
        'bookings'   => '예약',
        'mine'       => '내 예약',
        'all'        => '전체 예약',
        'seats'      => '그룹 좌석',
        'no-shows'   => '노쇼',
        'empty'      => '오늘은 예약이 없습니다.',
        'empty-mine' => '오늘 내 예약이 없습니다.',
    ],
    'orders'      => [
        'open'             => '진행 중',
        'awaiting_payment' => '결제 대기',
        'to_fulfil'        => '처리 대기',
        'refund_due'       => '환불 필요',
        'latest'           => '최근 주문',
        'empty'            => '아직 주문이 없습니다.',
    ],
    'reviews'     => [
        'pending'      => '{0}건 승인 대기 중',
        'none-pending' => '승인 대기 중인 리뷰가 없습니다.',
    ],
    'traffic'     => [
        'period' => '최근 {0}일',
    ],
    'revenue'     => [
        'today'       => '오늘',
        'month'       => '이번 달',
        'collected'   => '이번 달 수금액',
        'outstanding' => '미수금',
        'orders'      => '주문 {0}건',
        'empty'       => '이번 달 매출이 아직 없습니다.',
    ],
    'subscription' => [
        'free'        => '무료 플랜을 이용 중입니다.',
        'upgrade'     => '플랜 보기',
        'active'      => '활성',
        'pending'     => '대기 중',
        'suspended'   => '정지됨',
        'renews'      => '{0}에 갱신',
        'ends'        => '{0}에 종료',
        'invoice-due' => '청구서 {0}({1})의 결제를 기다리고 있습니다.',
        'pay'         => '결제하기',
    ],
];
