<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('dashboard');
});

Route::get('/service/fraud', function () {
    return view('services.fraud');
});

Route::get('/service/decision', function () {
    return view('services.decision');
});

Route::get('/service/logging', function () {
    return view('services.logging');
});

Route::get('/service/notification', function () {
    return view('services.notification');
});
