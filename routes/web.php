<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $data = [
        'appName' => 'OptimaSelf',
        'tagline' => 'Tingkatkan Potensi Dirimu Setiap Hari',
        'description' => 'Platform manajemen diri terbaik untuk melacak kebiasaan, mencatat jurnal, dan mencapai tujuan hidupmu dengan lebih terstruktur.',
        'features' => ['Goal Tracking', 'Habit Builder', 'Daily Journal', 'Progress Analytics']
    ];

    return view('home', $data);
});
