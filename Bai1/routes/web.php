<?php

use Illuminate\Support\Facades\Route;

Route::get('/','App\Http\Controllers\HomeController@index');
Route::get('/trang-chu','App\Http\Controllers\HomeController@index');

Route::get('/homenhe','App\Http\Controllers\HomeController@index');
Route::get('/tintuc','App\Http\Controllers\HomeController@hamtin');

Route::get('/trangchu', function () {
    return view('welcome');
});

Route::get('/gioithieu', function () {
    return view('about');
});

Route::get('/about','App\Http\Controllers\NewsController@index');
Route::get('/trangsanpham','App\Http\Controllers\ProductController@hamsp');
Route::get('/news','NewsController@index');
