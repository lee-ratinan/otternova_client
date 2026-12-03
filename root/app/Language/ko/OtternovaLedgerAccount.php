<?php
return [
    'fields' => [
        'account_name'  => '계정명',
        'account_type'  => '계정 유형',
        'currency_code' => '통화',
        'account_class' => '계정 분류',
    ],
    'enum'   => [
        'account_type'  => ['I' => '내부', 'X' => '외부'],
        'account_class' => ['A' => '자산', 'L' => '부채', 'E' => '자본', 'R' => '수익', 'X' => '비용'],
    ],
];
