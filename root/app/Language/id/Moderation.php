<?php

/**
 * Otternova's review and moderation of the session business and its products and services, as the API gives it
 * (review_status, moderation_status, moderation_notice); see the partial partials/moderation_notice
 */
return [
    'title'           => [
        'F' => 'Ditandai oleh Otternova',
        'P' => 'Menunggu peninjauan ulang',
        'B' => 'Diblokir oleh Otternova',
        'R' => 'Dihapus oleh Otternova',
    ],
    // the banner's text, by what it is about and its state
    'body'            => [
        'artifact' => [
            'F' => 'Otternova meminta Anda mengubah produk atau layanan ini. Tetap dijual; menyimpan perubahan Anda mengirimkannya untuk ditinjau lagi.',
            'P' => 'Terima kasih atas perubahan Anda. Otternova akan meninjau produk atau layanan ini lagi.',
            'B' => 'Otternova telah menghentikan penjualan produk atau layanan ini. Perbaiki yang diminta lalu simpan: akan ditinjau lagi, dan dapat dijual setelah Otternova membuka blokirnya.',
            'R' => 'Otternova telah menghapus produk atau layanan ini secara permanen. Tidak dapat diubah atau dijual lagi; pesanan yang ada tetap dilayani.',
        ],
        'business' => [
            'F' => 'Otternova meminta Anda mengubah detail bisnis Anda. Toko Anda tetap buka; menyimpan perubahan mengirimkannya untuk ditinjau lagi.',
            'P' => 'Terima kasih atas perubahan Anda. Otternova akan meninjau bisnis Anda lagi.',
            'B' => 'Otternova telah menutup toko Anda di OtterNovaMart. Perbaiki yang diminta lalu simpan detail bisnis Anda: akan ditinjau lagi, dan toko dapat dibuka setelah Otternova membuka blokirnya.',
            'R' => 'Otternova telah menghapus bisnis Anda dari OtterNovaMart secara permanen. Tidak dapat dibuka atau diubah; pesanan yang ada tetap dilayani.',
        ],
    ],
    'pending-too'     => 'Perubahan Anda menunggu peninjauan ulang.',
    'reason'          => 'Alasan',
    'message'         => 'Pesan dari Otternova',
    'on'              => 'Pada {0}',
    // the list's badges
    'badge'           => [
        'F' => 'Ditandai',
        'P' => 'Menunggu peninjauan',
        'B' => 'Diblokir',
        'R' => 'Dihapus',
    ],
    'column'          => 'Peninjauan',
    'variant-blocked' => 'Diblokir oleh Otternova: tidak dapat dijual sampai Otternova membuka blokirnya.',
    'variant-removed' => 'Dihapus oleh Otternova: tidak dapat diubah.',
    'status-blocked'  => 'Diblokir oleh Otternova: tidak dapat diaktifkan sampai Otternova membuka blokirnya.',
    'open-locked'     => 'Otternova telah memblokir atau menghapus bisnis ini, sehingga tokonya tidak dapat dibuka.',
    // the line above every page, while the business is flagged, blocked, removed or awaiting re-review
    'strip'           => [
        'F' => 'Otternova meminta Anda mengubah detail bisnis Anda.',
        'P' => 'Perubahan bisnis Anda menunggu peninjauan ulang.',
        'B' => 'Toko Anda di OtterNovaMart ditutup sampai Otternova membuka blokirnya.',
        'R' => 'Bisnis Anda telah dihapus dari OtterNovaMart.',
    ],
    'strip-link'      => 'Lihat bisnis Anda',
    // reason_code
    'reason_code'     => [
        'PROHIBITED'            => 'Barang terlarang atau dibatasi',
        'MISLEADING'            => 'Informasi menyesatkan atau tidak akurat',
        'INTELLECTUAL_PROPERTY' => 'Masalah kekayaan intelektual',
        'AUDIENCE'              => 'Tidak sesuai untuk audiensnya',
        'BUSINESS_TYPE'         => 'Tidak sesuai dengan jenis bisnis',
        'PRICING'               => 'Masalah harga',
        'OTHER'                 => 'Lainnya',
    ],
];
