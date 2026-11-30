<?php

use Illuminate\Support\Facades\Route;

// Beranda dari durio-indigo/index.html ditampilkan lewat resources/views/public/home.blade.php.
Route::view('/', 'public.home')->name('home');
Route::view('/tentang', 'public.about')->name('about');
Route::view('/layanan', 'public.services')->name('services');
Route::view('/portofolio', 'public.portfolio')->name('portfolio');
Route::view('/karir', 'public.career')->name('career');
Route::view('/kontak', 'public.contact')->name('contact');
