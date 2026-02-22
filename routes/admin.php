<?php


use Illuminate\Support\Facades\Route;

Route::apiResource('user', 'App\Http\Controllers\Admin\UserController');
Route::apiResource('article', 'App\Http\Controllers\Admin\ArticleController')->only(['index']);
