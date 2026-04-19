<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/login', '/dashboard/login')->name('login');

Route::get('/', function () {
    return view('welcome');
});
