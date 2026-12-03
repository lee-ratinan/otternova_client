<?php
return [
    'greeting'    => [
        // the dashboard's heading: the viewer's browser picks a bucket by its own clock and day, then one at random
        'morning'   => [
            'Selamat pagi, {0}! Kopi dulu, dasbor kemudian.',
            'Ayo semangat, {0}. Mari lihat agenda hari ini.',
        ],
        'afternoon' => [
            'Selamat siang, {0}. Semoga hari Anda berjalan lancar.',
            'Siang, {0}! Siap menuntaskan sisa hari ini?',
        ],
        'evening'   => [
            'Selamat malam, {0}. Masih lembur, atau sudah mau selesai?',
        ],
        'late'      => [
            'Wah, masih begadang! Apa yang kita kerjakan malam ini, {0}?',
        ],
        'monday'    => [
            'Selamat hari Senin, {0}! Tarik napas—Anda pasti bisa.',
        ],
        'friday'    => [
            'Selamat hari Jumat, {0}! Mari tutup minggu ini dengan gaya.',
        ],
        'weekend'   => [
            'Bekerja di akhir pekan, {0}? Itu baru dedikasi.',
        ],
        'generic'   => [
            'Selamat datang kembali, {0}. Mari selesaikan pekerjaan.',
            'Siap mewujudkan banyak hal, {0}?',
            'Mari capai target hari ini, {0}.',
        ],
    ],
    'birthday'    => [
        'title' => 'Selamat ulang tahun, {0}!',
        'note'  => 'Semoga hari Anda menyenangkan dan tahun ke depan penuh kebahagiaan.',
    ],
    'subtitle'    => 'Berikut yang terjadi di {0} hari ini.',
    'no-business' => 'Anda belum bekerja di bisnis mana pun. Buat bisnis untuk memulai.',
    'role'        => ['O' => 'Pemilik', 'M' => 'Manajer', 'E' => 'Staf'],
    'action'      => [
        'create-business' => 'Buat bisnis',
        'new-order'       => 'Pesanan baru',
        'my-calendar'     => 'Kalender saya',
        'new-session'     => 'Sesi baru',
        'staff'           => 'Staf',
        'revenue'         => 'Laporan pendapatan',
        'payroll'         => 'Gaji & komisi',
    ],
    'widget'      => [
        'revenue'      => 'Pendapatan',
        'today'        => 'Hari ini',
        'orders'       => 'Pesanan',
        'traffic'      => 'Lalu lintas situs web',
        'reviews'      => 'Ulasan',
        'subscription' => 'Langganan',
    ],
    'view-all'    => 'Lihat semua',
    'loading'     => 'Memuat…',
    'load-failed' => 'Tidak dapat memuat ini. Silakan coba lagi.',
    'retry'       => 'Coba lagi',
    'more'        => 'Dan {0} lainnya',
    'today'       => [
        'bookings'   => 'Pemesanan',
        'mine'       => 'Milik saya',
        'all'        => 'Semua pemesanan',
        'seats'      => 'Kursi grup',
        'no-shows'   => 'Tidak hadir',
        'empty'      => 'Tidak ada pemesanan hari ini.',
        'empty-mine' => 'Anda tidak memiliki pemesanan hari ini.',
    ],
    'orders'      => [
        'open'             => 'Terbuka',
        'awaiting_payment' => 'Menunggu pembayaran',
        'to_fulfil'        => 'Perlu dipenuhi',
        'refund_due'       => 'Perlu dikembalikan dananya',
        'latest'           => 'Pesanan terbaru',
        'empty'            => 'Belum ada pesanan.',
    ],
    'reviews'     => [
        'pending'      => '{0} menunggu persetujuan',
        'none-pending' => 'Tidak ada ulasan yang menunggu persetujuan.',
    ],
    'traffic'     => [
        'period' => '{0} hari terakhir',
    ],
    'revenue'     => [
        'today'       => 'Hari ini',
        'month'       => 'Bulan ini',
        'collected'   => 'Diterima bulan ini',
        'outstanding' => 'Belum dibayar',
        'orders'      => '{0} pesanan',
        'empty'       => 'Belum ada penjualan bulan ini.',
    ],
    'subscription' => [
        'free'        => 'Anda menggunakan paket gratis.',
        'upgrade'     => 'Lihat paket',
        'active'      => 'Aktif',
        'pending'     => 'Menunggu',
        'suspended'   => 'Ditangguhkan',
        'renews'      => 'Diperpanjang pada {0}',
        'ends'        => 'Berakhir pada {0}',
        'invoice-due' => 'Faktur {0} sebesar {1} menunggu pembayaran.',
        'pay'         => 'Bayar',
    ],
];
