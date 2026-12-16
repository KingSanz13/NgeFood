<?php

return [

    /*
    | Rekening tujuan transfer yang ditampilkan ke pembeli.
    | Ubah lewat file .env (PAYMENT_BANK_NAME, PAYMENT_BANK_NUMBER, PAYMENT_BANK_HOLDER)
    | atau langsung ganti nilai default di bawah.
    */
    'bank' => [
        'nama' => env('PAYMENT_BANK_NAME', 'BCA'),
        'nomor' => env('PAYMENT_BANK_NUMBER', '1234567890'),
        'atas_nama' => env('PAYMENT_BANK_HOLDER', 'Ngefood'),
    ],

];
