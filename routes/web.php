<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about',['nama' => 'Intan Pratama Meidyasari']);
});

Route::get('/kreasi', function () {
    return view('kreasi');
});

Route::get('/galeri', function () {
    return view('galeri');
});
