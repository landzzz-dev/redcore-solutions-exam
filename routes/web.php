<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Inertia\Inertia;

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

// Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::get('/login', [LoginController::class, 'create'])->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        $user = auth()->user()->load('role');
        return Inertia::render('App', [
            // 'user' => [
            //     'id' => $user->id,
            //     'full_name' => $user->full_name,
            //     'email_address' => $user->email_address,
            //     'role' => $user->role ? $user->role->role_name : null
            // ]
            'user' => $user
        ]);
    });
});

