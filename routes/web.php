<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/login', '/dashboard/login')->name('login');

Route::view('/', 'landing')->name('home');

Route::view('/portal', 'welcome')->name('portal');
