<?php

// Pengaturan khusus sistem pelayanan surat. Nilainya diambil dari file .env.
return [
    // SR-09: petugas otomatis keluar kalau diam selama sekian menit.
    'timeout_menit' => (int) env('SESI_TIMEOUT_MENIT', 15),

    // Warga bisa membuka hasil cek status selama sekian menit, lalu harus isi ulang.
    'akses_warga_menit' => 15,

    // Tabel 3.7: yang memverifikasi surat adalah operator.
    // Ubah ke true di .env kalau admin juga boleh memverifikasi.
    'admin_bisa_verifikasi' => (bool) env('ADMIN_BISA_VERIFIKASI', false),

    // Dipakai seeder saat membuat akun pertama.
    'password_awal' => [
        'admin' => env('ADMIN_PASSWORD_AWAL'),
        'operator' => env('OPERATOR_PASSWORD_AWAL'),
    ],

    // Isian tambahan tiap template. Kuncinya sama dengan kolom kode_template
    // dan nama file di resources/views/surat.
    'template' => [
        'domisili' => [],
        'usaha' => [
            'nama_usaha' => 'Nama usaha',
            'bidang_usaha' => 'Bidang usaha',
            'alamat_usaha' => 'Alamat usaha',
        ],
        'pengantar' => [
            'tujuan_surat' => 'Ditujukan kepada',
        ],
    ],

    'agama' => ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Kepercayaan terhadap Tuhan YME'],
    'jenis_kelamin' => ['Laki-laki', 'Perempuan'],
];
