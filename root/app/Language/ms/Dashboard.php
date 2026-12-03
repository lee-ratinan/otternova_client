<?php
return [
    'greeting'    => [
        // the dashboard's heading: the viewer's browser picks a bucket by its own clock and day, then one at random
        'morning'   => [
            'Selamat pagi, {0}! Kopi dahulu, papan pemuka kemudian.',
            'Ayuh bersemangat, {0}. Mari lihat agenda hari ini.',
        ],
        'afternoon' => [
            'Selamat petang, {0}. Semoga hari anda berjalan lancar.',
            'Petang, {0}! Bersedia untuk menyelesaikan baki hari ini?',
        ],
        'evening'   => [
            'Selamat malam, {0}. Masih bekerja lewat malam, atau sudah hendak berhenti?',
        ],
        'late'      => [
            'Lewat malam pun masih berjaga! Apa yang kita usahakan malam ini, {0}?',
        ],
        'monday'    => [
            'Selamat hari Isnin, {0}! Tarik nafas—anda pasti boleh.',
        ],
        'friday'    => [
            'Selamat hari Jumaat, {0}! Mari tutup minggu ini dengan bergaya.',
        ],
        'weekend'   => [
            'Bekerja pada hujung minggu, {0}? Itulah dedikasi.',
        ],
        'generic'   => [
            'Selamat kembali, {0}. Mari selesaikan kerja.',
            'Bersedia untuk merealisasikan sesuatu, {0}?',
            'Mari capai matlamat hari ini, {0}.',
        ],
    ],
    'birthday'    => [
        'title' => 'Selamat hari jadi, {0}!',
        'note'  => 'Semoga hari anda indah dan tahun mendatang penuh kejayaan.',
    ],
    'subtitle'    => 'Inilah yang berlaku di {0} hari ini.',
    'no-business' => 'Anda belum bekerja dalam mana-mana perniagaan. Cipta satu untuk bermula.',
    'role'        => ['O' => 'Pemilik', 'M' => 'Pengurus', 'E' => 'Kakitangan'],
    'action'      => [
        'create-business' => 'Cipta perniagaan',
        'new-order'       => 'Pesanan baharu',
        'my-calendar'     => 'Kalendar saya',
        'new-session'     => 'Sesi baharu',
        'staff'           => 'Kakitangan',
        'revenue'         => 'Laporan hasil',
        'payroll'         => 'Gaji & komisen',
    ],
    'widget'      => [
        'revenue'      => 'Hasil',
        'today'        => 'Hari ini',
        'orders'       => 'Pesanan',
        'traffic'      => 'Trafik laman web',
        'reviews'      => 'Ulasan',
        'subscription' => 'Langganan',
    ],
    'view-all'    => 'Lihat semua',
    'loading'     => 'Memuatkan…',
    'load-failed' => 'Tidak dapat memuatkan ini. Sila cuba lagi.',
    'retry'       => 'Cuba lagi',
    'more'        => 'Dan {0} lagi',
    'today'       => [
        'bookings'   => 'Tempahan',
        'mine'       => 'Milik saya',
        'all'        => 'Semua tempahan',
        'seats'      => 'Tempat kumpulan',
        'no-shows'   => 'Tidak hadir',
        'empty'      => 'Tiada tempahan hari ini.',
        'empty-mine' => 'Anda tiada tempahan hari ini.',
    ],
    'orders'      => [
        'open'             => 'Terbuka',
        'awaiting_payment' => 'Menunggu pembayaran',
        'to_fulfil'        => 'Untuk dipenuhi',
        'refund_due'       => 'Bayaran balik tertunggak',
        'latest'           => 'Pesanan terkini',
        'empty'            => 'Belum ada pesanan.',
    ],
    'reviews'     => [
        'pending'      => '{0} menunggu kelulusan',
        'none-pending' => 'Tiada ulasan yang menunggu kelulusan.',
    ],
    'traffic'     => [
        'period' => '{0} hari terakhir',
    ],
    'revenue'     => [
        'today'       => 'Hari ini',
        'month'       => 'Bulan ini',
        'collected'   => 'Dikutip bulan ini',
        'outstanding' => 'Tertunggak',
        'orders'      => '{0} pesanan',
        'empty'       => 'Belum ada jualan bulan ini.',
    ],
    'subscription' => [
        'free'        => 'Anda menggunakan pelan percuma.',
        'upgrade'     => 'Lihat pelan',
        'active'      => 'Aktif',
        'pending'     => 'Belum Selesai',
        'suspended'   => 'Digantung',
        'renews'      => 'Diperbaharui pada {0}',
        'ends'        => 'Tamat pada {0}',
        'invoice-due' => 'Invois {0} sebanyak {1} sedang menunggu pembayaran.',
        'pay'         => 'Bayar',
    ],
];
