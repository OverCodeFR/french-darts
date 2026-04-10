<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/scoring/{any?}', function () {
    return view('scoring');
})->where('any', '.*');
