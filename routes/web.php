<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin-gratis', function () {
    return view('adminGratis');
})->name('admin.gratis');

Route::get('/admin-user', function () {
    return view('adminUsu');
})->name('admin.usu');

Route::get('/admin-descuento', function () {
    return view('adminDes');
})->name('admin.Des');

Route::get('/admin-Juegos', function () {
    return view('welcome');
})->name('admin.juegos');

Route::get('/cliente', function () {
    return view('cliente');
})->name('cliente');

Route::get('/compra', function () {
    return view('compra');
})->name('compra');