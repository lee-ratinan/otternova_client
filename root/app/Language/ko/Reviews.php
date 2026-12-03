<?php
return [
    'title'          => '리뷰',
    'subtitle'       => '{0}의 상품 및 서비스에 대한 고객 리뷰입니다. 리뷰를 승인하면 다른 고객에게 표시되고 평점에 반영되며, 숨기면 게시가 중단됩니다.',
    'load-failed'    => '리뷰를 불러올 수 없습니다. 다시 시도해 주세요.',
    'action-failed'  => '리뷰를 저장할 수 없습니다. 다시 시도해 주세요.',
    'approve'        => '승인',
    'hide'           => '숨기기',
    'replied'        => '답글:',
    'summary'        => [
        'title'    => '{0}의 평점',
        'subtitle' => '모든 상품 및 서비스 합계, 승인된 리뷰만 포함.',
        'count'    => '승인된 리뷰 {0}개',
        'none'     => '아직 승인된 리뷰가 없습니다',
        'stars'    => '별 {0}개',
        'heading'  => '평점',
    ],
    'column'         => [
        'created_at'    => '날짜',
        'artifact_name' => '상품 또는 서비스',
        'customer_name' => '고객',
        'rating'        => '평점',
        'review'        => '리뷰',
        'review_status' => '상태',
        'actions'       => '작업',
    ],
    'filter'         => [
        'review_status' => '상태',
    ],
    'enum'           => [
        'review_status' => ['P' => '대기 중', 'A' => '승인됨', 'H' => '숨김'],
    ],
];
