<?php

/**
 * Otternova's review and moderation of the session business and its products and services, as the API gives it
 * (review_status, moderation_status, moderation_notice); see the partial partials/moderation_notice
 */
return [
    'title'           => [
        'F' => 'Otternovaによりフラグ付け',
        'P' => '再審査待ち',
        'B' => 'Otternovaによりブロック',
        'R' => 'Otternovaにより削除',
    ],
    // the banner's text, by what it is about and its state
    'body'            => [
        'artifact' => [
            'F' => 'Otternovaがこの商品・サービスの修正を求めています。販売は継続されます。変更を保存すると再審査に送られます。',
            'P' => '変更ありがとうございます。Otternovaがこの商品・サービスを再審査します。',
            'B' => 'Otternovaがこの商品・サービスの販売を停止しました。指摘された点を修正して保存してください。再審査され、Otternovaがブロックを解除すると再び販売できます。',
            'R' => 'Otternovaがこの商品・サービスを完全に削除しました。変更や販売はできません。既存の注文は引き続き対応されます。',
        ],
        'business' => [
            'F' => 'Otternovaが事業情報の修正を求めています。ショップは営業を続けます。変更を保存すると再審査に送られます。',
            'P' => '変更ありがとうございます。Otternovaが事業を再審査します。',
            'B' => 'OtternovaがOtterNovaMartのショップを閉鎖しました。指摘された点を修正して事業情報を保存してください。再審査され、Otternovaがブロックを解除するとショップを開けます。',
            'R' => 'OtternovaがOtterNovaMartから事業を完全に削除しました。開店や変更はできません。既存の注文は引き続き対応されます。',
        ],
    ],
    'pending-too'     => '変更は再審査待ちです。',
    'reason'          => '理由',
    'message'         => 'Otternovaからのメッセージ',
    'on'              => '{0}',
    // the list's badges
    'badge'           => [
        'F' => 'フラグ付き',
        'P' => '再審査待ち',
        'B' => 'ブロック中',
        'R' => '削除済み',
    ],
    'column'          => '審査',
    'variant-blocked' => 'Otternovaによりブロック：ブロックが解除されるまで販売できません。',
    'variant-removed' => 'Otternovaにより削除：変更できません。',
    'status-blocked'  => 'Otternovaによりブロック：ブロックが解除されるまで有効にできません。',
    'open-locked'     => 'Otternovaがこの事業をブロックまたは削除したため、ショップを開けません。',
    // the line above every page, while the business is flagged, blocked, removed or awaiting re-review
    'strip'           => [
        'F' => 'Otternovaが事業情報の修正を求めています。',
        'P' => '事業情報の変更は再審査待ちです。',
        'B' => 'Otternovaがブロックを解除するまで、OtterNovaMartのショップは閉鎖されています。',
        'R' => '事業はOtterNovaMartから削除されました。',
    ],
    'strip-link'      => '事業を見る',
    // reason_code
    'reason_code'     => [
        'PROHIBITED'            => '禁止・制限されている商品',
        'MISLEADING'            => '誤解を招く・不正確な情報',
        'INTELLECTUAL_PROPERTY' => '知的財産に関する懸念',
        'AUDIENCE'              => '対象者に適していない',
        'BUSINESS_TYPE'         => '事業の種類と一致しない',
        'PRICING'               => '価格に関する懸念',
        'OTHER'                 => 'その他',
    ],
];
