<?php
return [
    'fields'             => [
        'store_name'             => '매장명',
        'store_type'             => '매장 유형',
        'store_timezone'         => '시간대',
        'store_phone_number'     => '전화번호',
        'store_address_line_1'   => '주소 1',
        'store_address_line_2'   => '주소 2',
        'store_city'             => '시/군/구',
        'store_subdivision_code' => '시/도',
        'store_postal_code'      => '우편번호',
        'google_maps_url'        => 'Google 지도 링크',
        'receipt_format'         => '영수증 프린터',
        'receipt_footer'         => '영수증 하단 문구',
    ],
    'enum'               => [
        'store_type'     => ['P' => '오프라인 매장', 'O' => '온라인 스토어'],
        'receipt_format' => ['58mm' => '감열지 58mm', '80mm' => '감열지 80mm', 'A4' => 'A4 용지'],
    ],
    'invalidSubdivision' => '이 시/도는 비즈니스 소재 국가에 속하지 않습니다.',
];
