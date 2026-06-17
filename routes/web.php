<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('comics');
}) -> name('comics');

Route::get('/movies', function () {
    return view('movies');
}) -> name('movies');
