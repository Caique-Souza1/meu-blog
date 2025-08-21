<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;    

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/', PostController::class)->names([
'index' => 'posts.index',
'create' => 'posts.create',
'store' => 'posts.store',
'show' => 'posts.show',
'edit' => 'posts.edit',
'update' => 'posts.update',
'destroy' => 'posts.destroy',
]);

Route::resource('posts', \App\Http\Controllers\PostController::class);