<?php
return [
    'greeting'    => [
        // the dashboard's heading: the viewer's browser picks a bucket by its own clock and day, then one at random
        'morning'   => [
            '早安，{0}！先來杯咖啡，再看儀表板。',
            '早安，{0}。來看看今天有什麼安排。',
        ],
        'afternoon' => [
            '午安，{0}。希望您今天一切順利。',
            '午安，{0}！準備好迎接接下來的工作了嗎？',
        ],
        'evening'   => [
            '晚上好，{0}。還在加班，還是準備收工了？',
        ],
        'late'      => [
            '這麼晚還沒睡！{0}，今晚要忙些什麼呢？',
        ],
        'monday'    => [
            '週一快樂，{0}！深呼吸——您一定可以的。',
        ],
        'friday'    => [
            '週五快樂，{0}！讓我們漂亮地結束這一週。',
        ],
        'weekend'   => [
            '週末還在工作，{0}？真是敬業。',
        ],
        'generic'   => [
            '歡迎回來，{0}。我們開始吧。',
            '準備好大展身手了嗎，{0}？',
            '今天一起衝刺目標吧，{0}。',
        ],
    ],
    'birthday'    => [
        'title' => '{0}，生日快樂！',
        'note'  => '祝您今天過得愉快，來年一切順利。',
    ],
    'subtitle'    => '以下是{0}今天的動態。',
    'no-business' => '您尚未在任何商家工作。建立一個商家即可開始。',
    'role'        => ['O' => '負責人', 'M' => '經理', 'E' => '員工'],
    'action'      => [
        'create-business' => '建立商家',
        'new-order'       => '新訂單',
        'my-calendar'     => '我的行事曆',
        'new-session'     => '新場次',
        'staff'           => '員工',
        'revenue'         => '營收報表',
        'payroll'         => '薪資與佣金',
    ],
    'widget'      => [
        'revenue'      => '營收',
        'today'        => '今天',
        'orders'       => '訂單',
        'traffic'      => '網站流量',
        'reviews'      => '評價',
        'subscription' => '訂閱',
    ],
    'view-all'    => '檢視全部',
    'loading'     => '載入中…',
    'load-failed' => '無法載入。請再試一次。',
    'retry'       => '重試',
    'more'        => '還有 {0} 項',
    'today'       => [
        'bookings'   => '預約',
        'mine'       => '我的',
        'all'        => '所有預約',
        'seats'      => '團體名額',
        'no-shows'   => '未到場',
        'empty'      => '今天沒有預約。',
        'empty-mine' => '您今天沒有預約。',
    ],
    'orders'      => [
        'open'             => '進行中',
        'awaiting_payment' => '等待付款',
        'to_fulfil'        => '待處理',
        'refund_due'       => '待退款',
        'latest'           => '最新訂單',
        'empty'            => '尚無訂單。',
    ],
    'reviews'     => [
        'pending'      => '{0} 則等待核准',
        'none-pending' => '沒有等待核准的評價。',
    ],
    'traffic'     => [
        'period' => '過去 {0} 天',
    ],
    'revenue'     => [
        'today'       => '今天',
        'month'       => '本月',
        'collected'   => '本月已收',
        'outstanding' => '未收款',
        'orders'      => '{0} 筆訂單',
        'empty'       => '本月尚無銷售。',
    ],
    'subscription' => [
        'free'        => '您正在使用免費方案。',
        'upgrade'     => '查看方案',
        'active'      => '啟用',
        'pending'     => '待處理',
        'suspended'   => '已暫停',
        'renews'      => '於 {0} 續訂',
        'ends'        => '於 {0} 結束',
        'invoice-due' => '發票 {0}（{1}）等待付款。',
        'pay'         => '付款',
    ],
];
