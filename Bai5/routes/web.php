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
Route::get('/kiemthu','App\Http\Controllers\AdminController@index1');


// day la phan quan tri administraotor
Route::get('/admin','App\Http\Controllers\AdminController@index');
Route::get('/dashboard','App\Http\Controllers\AdminController@show_dashboard');
Route::post('/admin-dashboard','App\Http\Controllers\AdminController@dashboard');
Route::get('/logout','App\Http\Controllers\AdminController@logout');

//Category Product
Route::get('/add-category-product','App\Http\Controllers\CategoryProduct@add_category_product');
Route::get('/all-category-product','App\Http\Controllers\CategoryProduct@all_category_product');
Route::post('/save-category-product','App\Http\Controllers\CategoryProduct@save_category_product');
Route::get('/unactive-category-product/{category_product_id}','App\Http\Controllers\CategoryProduct@unactive_category_product');
Route::get('/active-category-product/{category_product_id}','App\Http\Controllers\CategoryProduct@active_category_product');
