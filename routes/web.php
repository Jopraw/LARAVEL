<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/main', function () {
    return view('main');
});

Route::get('/action', function () {
    return view('action');
});

Route::get('/tablemain', function () {
    return view('tablemain');
});