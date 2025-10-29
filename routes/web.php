<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\cachecontroller;

Route::get('/cache-test', function () {
    return view('cache-test');
});

Route::get('/cached-image', [cachecontroller::class, 'cachedImage']);
Route::get('/cached-css', [cachecontroller::class, 'cachedCss']);


