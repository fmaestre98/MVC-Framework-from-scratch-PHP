<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\UserController;
use Lib\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);

Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login'])->middleware('csrf');
Route::post('/logout', [AuthController::class, 'logout'])->middleware(['csrf', 'auth']);

Route::get('/users', [UserController::class, 'index']);
Route::get('/users/create', [UserController::class, 'create'])->middleware('auth');
Route::post('/users', [UserController::class, 'store'])->middleware(['csrf', 'auth']);
Route::get('/users/:id', [UserController::class, 'show']);

Route::get('/group/:groupName', static function (string $groupName) {
    return 'Group: ' . $groupName;
});
