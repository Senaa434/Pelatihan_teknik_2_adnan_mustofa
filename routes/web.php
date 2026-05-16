<?php

use Illuminate\Support\Facades\Route;

// Rute untuk welcome.blade.php
Route::get('/', function () {
    return view('welcome');
});

// Rute untuk detail-produk.blade.php
Route::get('/detail-produk', function () {
    return view('detail-produk');
});

// Rute untuk Pelatihan_1
Route::get('/public', function (){
    return view('Pelatihan_1.html');
});