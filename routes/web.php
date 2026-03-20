<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReparationController;
use App\Http\Controllers\TechnicienController;
use App\Http\Controllers\VehicleController;

Route::get('/', function () {
    return view('admin.landing_page');
})->name('home');

Route::get('/admin/login', function () {
    return view('auth.login');
})->name('login');


Route::post('/admin/login', [LoginController::class, 'login'])
->name('connexion');


Route::get('/admin/register', function () {
    return view('auth.register');
})->name('register');

Route::delete('/admin/logout', [LogoutController::class, 'logout'])
->name('logout');

Route::post('/admin/register', 
[RegisterController::class, 'register'])
->name('registration');



Route::middleware(['auth',])->group(function () {

    Route::get('/admin', function () {
        return view('admin.landing_page');
    })->name('home');


    Route::resource('reparations', ReparationController::class);
    Route::resource('techniciens', TechnicienController::class);
    Route::resource('vehicles', VehicleController::class);
});
