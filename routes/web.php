<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'pages.home')->name('home');
Route::view('/clientes', 'pages.clients')->name('clients');
Route::view('/coches', 'pages.cars')->name('cars');
Route::view('/revisiones', 'pages.inspections')->name('inspections');
Route::view('/consultas', 'pages.consultations')->name('consultations');
