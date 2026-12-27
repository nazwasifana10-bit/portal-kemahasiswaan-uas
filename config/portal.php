<?php

return [
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Media Storage Disk
    |--------------------------------------------------------------------------
    |
    | Disk filesystem yang dipakai untuk menyimpan gambar hasil unggahan admin.
    | Nilainya diambil dari env MEDIA_DISK (default: public).
    |
    */
    'media_disk' => env('MEDIA_DISK', 'public'),
];
