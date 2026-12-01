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
Route::view('/equipos', 'pages.teams')->name('teams');
Route::view('/jugadores', 'pages.players')->name('players');
Route::view('/goles', 'pages.goals')->name('goals');

