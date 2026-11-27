<?php

/**
 * Otternova's review and moderation of the session business and its products and services, as the API gives it
 * (review_status, moderation_status, moderation_notice); see the partial partials/moderation_notice
 */
return [
    'title'           => [
        'F' => 'Ditanda oleh Otternova',
        'P' => 'Menunggu semakan semula',
        'B' => 'Disekat oleh Otternova',
        'R' => 'Dialih keluar oleh Otternova',
    ],
    // the banner's text, by what it is about and its state
    'body'            => [
        'artifact' => [
            'F' => 'Otternova meminta anda mengubah produk atau perkhidmatan ini. Ia kekal dijual; menyimpan perubahan anda menghantarnya untuk disemak semula.',
            'P' => 'Terima kasih atas perubahan anda. Otternova akan menyemak produk atau perkhidmatan ini semula.',
            'B' => 'Otternova telah menghentikan jualan produk atau perkhidmatan ini. Betulkan apa yang diminta dan simpan: ia akan disemak semula, dan boleh dijual selepas Otternova membuka sekatannya.',
            'R' => 'Otternova telah mengalih keluar produk atau perkhidmatan ini secara kekal. Ia tidak boleh diubah atau dijual lagi; pesanan sedia ada masih dihormati.',
        ],
        'business' => [
            'F' => 'Otternova meminta anda mengubah butiran perniagaan anda. Kedai anda kekal dibuka; menyimpan perubahan menghantarnya untuk disemak semula.',
            'P' => 'Terima kasih atas perubahan anda. Otternova akan menyemak perniagaan anda semula.',
            'B' => 'Otternova telah menutup kedai anda di OtterNovaMart. Betulkan apa yang diminta dan simpan butiran perniagaan anda: ia akan disemak semula, dan kedai boleh dibuka selepas Otternova membuka sekatannya.',
            'R' => 'Otternova telah mengalih keluar perniagaan anda dari OtterNovaMart secara kekal. Ia tidak boleh dibuka atau diubah; pesanan sedia ada masih dihormati.',
        ],
    ],
    'pending-too'     => 'Perubahan anda sedang menunggu semakan semula.',
    'reason'          => 'Sebab',
    'message'         => 'Mesej daripada Otternova',
    'on'              => 'Pada {0}',
    // the list's badges
    'badge'           => [
        'F' => 'Ditanda',
        'P' => 'Menunggu semakan',
        'B' => 'Disekat',
        'R' => 'Dialih keluar',
    ],
    'column'          => 'Semakan',
    'variant-blocked' => 'Disekat oleh Otternova: ia tidak boleh dijual sehingga Otternova membuka sekatannya.',
    'variant-removed' => 'Dialih keluar oleh Otternova: ia tidak boleh diubah.',
    'status-blocked'  => 'Disekat oleh Otternova: ia tidak boleh diaktifkan sehingga Otternova membuka sekatannya.',
    'open-locked'     => 'Otternova telah menyekat atau mengalih keluar perniagaan ini, jadi kedainya tidak boleh dibuka.',
    // the line above every page, while the business is flagged, blocked, removed or awaiting re-review
    'strip'           => [
        'F' => 'Otternova meminta anda mengubah butiran perniagaan anda.',
        'P' => 'Perubahan perniagaan anda sedang menunggu semakan semula.',
        'B' => 'Kedai anda di OtterNovaMart ditutup sehingga Otternova membuka sekatannya.',
        'R' => 'Perniagaan anda telah dialih keluar dari OtterNovaMart.',
    ],
    'strip-link'      => 'Lihat perniagaan anda',
    // reason_code
    'reason_code'     => [
        'PROHIBITED'            => 'Barang larangan atau terhad',
        'MISLEADING'            => 'Maklumat mengelirukan atau tidak tepat',
        'INTELLECTUAL_PROPERTY' => 'Isu harta intelek',
        'AUDIENCE'              => 'Tidak sesuai untuk khalayaknya',
        'BUSINESS_TYPE'         => 'Tidak sepadan dengan jenis perniagaan',
        'PRICING'               => 'Isu harga',
        'OTHER'                 => 'Lain-lain',
    ],
];
