<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/projects', function () {
    return view('projects');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/messages', function () {
    return view('messages');
});
use App\Http\Controllers\ProjectController;

Route::get('/projects', [ProjectController::class, 'index']);

Route::post('/projects', [ProjectController::class, 'store']);

Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);
Route::get('/projects/edit/{id}', [ProjectController::class, 'edit']);

Route::put('/projects/{id}', [ProjectController::class, 'update']);
use App\Http\Controllers\MessageController;

Route::post('/contact', [MessageController::class,'store']);

Route::get('/messages', [MessageController::class,'index']);
