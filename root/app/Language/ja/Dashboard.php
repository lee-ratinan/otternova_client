<?php
return [
    'greeting'    => [
        // the dashboard's heading: the viewer's browser picks a bucket by its own clock and day, then one at random
        'morning'   => [
            'おはようございます、{0}さん！まずはコーヒー、ダッシュボードはその後で。',
            'おはようございます、{0}さん。今日の予定を確認しましょう。',
        ],
        'afternoon' => [
            'こんにちは、{0}さん。順調な一日をお過ごしでしょうか。',
            'こんにちは、{0}さん！午後もがんばりましょう。',
        ],
        'evening'   => [
            'こんばんは、{0}さん。遅くまでお仕事ですか、それともそろそろ終わりですか？',
        ],
        'late'      => [
            '夜更かしですね！今夜は何に取り組みますか、{0}さん？',
        ],
        'monday'    => [
            '月曜日ですね、{0}さん！深呼吸して、きっと大丈夫です。',
        ],
        'friday'    => [
            '金曜日ですね、{0}さん！今週も気持ちよく締めくくりましょう。',
        ],
        'weekend'   => [
            '週末もお仕事ですか、{0}さん？頭が下がります。',
        ],
        'generic'   => [
            'おかえりなさい、{0}さん。さあ、始めましょう。',
            '{0}さん、今日も成果を出していきましょう。',
            '{0}さん、今日も目標達成を目指しましょう。',
        ],
    ],
    'birthday'    => [
        'title' => 'お誕生日おめでとうございます、{0}さん！',
        'note'  => '素敵な一日と、すばらしい一年になりますように。',
    ],
    'subtitle'    => '今日の{0}の状況です。',
    'no-business' => 'まだどのビジネスにも所属していません。ビジネスを作成して始めましょう。',
    'role'        => ['O' => 'オーナー', 'M' => 'マネージャー', 'E' => 'スタッフ'],
    'action'      => [
        'create-business' => 'ビジネスを作成',
        'new-order'       => '新しい注文',
        'my-calendar'     => 'マイカレンダー',
        'new-session'     => '新しいセッション',
        'staff'           => 'スタッフ',
        'revenue'         => '売上レポート',
        'payroll'         => '給与・歩合',
    ],
    'widget'      => [
        'revenue'      => '売上',
        'today'        => '今日',
        'orders'       => '注文',
        'traffic'      => 'ウェブサイトのアクセス',
        'reviews'      => 'レビュー',
        'subscription' => 'サブスクリプション',
    ],
    'view-all'    => 'すべて表示',
    'loading'     => '読み込み中…',
    'load-failed' => '読み込めませんでした。もう一度お試しください。',
    'retry'       => '再試行',
    'more'        => 'ほか{0}件',
    'today'       => [
        'bookings'   => '予約',
        'mine'       => '自分',
        'all'        => 'すべての予約',
        'seats'      => 'グループの席',
        'no-shows'   => '無断キャンセル',
        'empty'      => '今日の予約はありません。',
        'empty-mine' => '今日のあなたの予約はありません。',
    ],
    'orders'      => [
        'open'             => '未完了',
        'awaiting_payment' => '支払い待ち',
        'to_fulfil'        => '対応待ち',
        'refund_due'       => '返金待ち',
        'latest'           => '最新の注文',
        'empty'            => '注文はまだありません。',
    ],
    'reviews'     => [
        'pending'      => '{0}件が承認待ち',
        'none-pending' => '承認待ちのレビューはありません。',
    ],
    'traffic'     => [
        'period' => '過去{0}日間',
    ],
    'revenue'     => [
        'today'       => '今日',
        'month'       => '今月',
        'collected'   => '今月の入金額',
        'outstanding' => '未収金',
        'orders'      => '注文 {0}件',
        'empty'       => '今月の売上はまだありません。',
    ],
    'subscription' => [
        'free'        => 'フリープランをご利用中です。',
        'upgrade'     => 'プランを見る',
        'active'      => '有効',
        'pending'     => '保留中',
        'suspended'   => '停止中',
        'renews'      => '{0}に更新',
        'ends'        => '{0}に終了',
        'invoice-due' => '請求書 {0}（{1}）のお支払いが未完了です。',
        'pay'         => '支払う',
    ],
];
