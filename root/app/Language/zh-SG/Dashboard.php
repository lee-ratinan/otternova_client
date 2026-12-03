<?php
return [
    'greeting'    => [
        // the dashboard's heading: the viewer's browser picks a bucket by its own clock and day, then one at random
        'morning'   => [
            '早上好，{0}！先来杯咖啡，再看仪表板。',
            '早上好，{0}。来看看今天有什么安排。',
        ],
        'afternoon' => [
            '下午好，{0}。希望您今天一切顺利。',
            '下午好，{0}！准备好迎接接下来的工作了吗？',
        ],
        'evening'   => [
            '晚上好，{0}。还在加班，还是准备收工了？',
        ],
        'late'      => [
            '这么晚还没睡！{0}，今晚要忙些什么呢？',
        ],
        'monday'    => [
            '周一快乐，{0}！深呼吸——您一定可以的。',
        ],
        'friday'    => [
            '周五快乐，{0}！让我们漂亮地结束这一周。',
        ],
        'weekend'   => [
            '周末还在工作，{0}？真是敬业。',
        ],
        'generic'   => [
            '欢迎回来，{0}。我们开始吧。',
            '准备好大展身手了吗，{0}？',
            '今天一起冲刺目标吧，{0}。',
        ],
    ],
    'birthday'    => [
        'title' => '{0}，生日快乐！',
        'note'  => '祝您今天过得愉快，来年一切顺利。',
    ],
    'subtitle'    => '以下是{0}今天的动态。',
    'no-business' => '您尚未在任何商家工作。创建一个商家即可开始。',
    'role'        => ['O' => '负责人', 'M' => '经理', 'E' => '员工'],
    'action'      => [
        'create-business' => '创建商家',
        'new-order'       => '新订单',
        'my-calendar'     => '我的日历',
        'new-session'     => '新课节',
        'staff'           => '员工',
        'revenue'         => '营收报告',
        'payroll'         => '薪资与佣金',
    ],
    'widget'      => [
        'revenue'      => '营收',
        'today'        => '今天',
        'orders'       => '订单',
        'traffic'      => '网站流量',
        'reviews'      => '评价',
        'subscription' => '订阅',
    ],
    'view-all'    => '查看全部',
    'loading'     => '加载中…',
    'load-failed' => '无法加载。请再试一次。',
    'retry'       => '重试',
    'more'        => '还有 {0} 项',
    'today'       => [
        'bookings'   => '预约',
        'mine'       => '我的',
        'all'        => '所有预约',
        'seats'      => '团体名额',
        'no-shows'   => '未到场',
        'empty'      => '今天没有预约。',
        'empty-mine' => '您今天没有预约。',
    ],
    'orders'      => [
        'open'             => '进行中',
        'awaiting_payment' => '等待付款',
        'to_fulfil'        => '待处理',
        'refund_due'       => '待退款',
        'latest'           => '最新订单',
        'empty'            => '尚无订单。',
    ],
    'reviews'     => [
        'pending'      => '{0} 条等待批准',
        'none-pending' => '没有等待批准的评价。',
    ],
    'traffic'     => [
        'period' => '过去 {0} 天',
    ],
    'revenue'     => [
        'today'       => '今天',
        'month'       => '本月',
        'collected'   => '本月已收',
        'outstanding' => '未收款',
        'orders'      => '{0} 笔订单',
        'empty'       => '本月尚无销售。',
    ],
    'subscription' => [
        'free'        => '您正在使用免费配套。',
        'upgrade'     => '查看配套',
        'active'      => '启用',
        'pending'     => '待处理',
        'suspended'   => '已暂停',
        'renews'      => '于 {0} 续订',
        'ends'        => '于 {0} 结束',
        'invoice-due' => '发票 {0}（{1}）等待付款。',
        'pay'         => '付款',
    ],
];
