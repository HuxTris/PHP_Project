<?php


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/thong_bao', function () {
    $test1 = app('ThongBaoHT');
    return $test1->__construct();
});