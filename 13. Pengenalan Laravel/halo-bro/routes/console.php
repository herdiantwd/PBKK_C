<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:about', function () {
    $this->comment('Aplikasi Halo Bro menggunakan routing, controller, dan view Laravel.');
})->purpose('Menampilkan ringkasan aplikasi');
