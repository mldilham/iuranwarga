<?php

use Illuminate\Support\Facades\Route;

Route::get('/homee', function () {
    return view('welcome');
});
