<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas web
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas web. RouteServiceProvider las carga y
| las asigna al grupo de middleware "web".
|
*/

Route::view('/', 'pages.home')->name('home');
Route::view('/clientes', 'pages.clients')->name('clients');
Route::view('/coches', 'pages.cars')->name('cars');
Route::view('/revisiones', 'pages.inspections')->name('inspections');
Route::view('/consultas', 'pages.consultations')->name('consultations');
