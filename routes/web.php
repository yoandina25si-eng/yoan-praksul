
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;

// GUEST
Route::get('/', function () {
    return view('guest.index');
})->name('guest.index');

Route::get('/auth', function () {
    return view('guest.login');
})->name('guest.login');

// PROSES LOGIN
Route::post('/auth', [AuthController::class, 'login'])
    ->name('guest.login.process');

Route::get('/register', function () {
    return view('guest.register');
})->name('guest.register');

// ADMIN
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('users', UserController::class)->except(['show']);

});
