<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReparationController;
use App\Http\Controllers\TechnicienController;
use App\Http\Controllers\VehicleController;

// public landing page for guests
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



Route::get('/Techniciens', [TechnicienController::class, 'index'])->name('techniciens.index');

Route::get('/Techniciens/create', [TechnicienController::class, 'create'])->name('techniciens.create');

Route::post('/Techniciens', [TechnicienController::class, 'store'])->name('techniciens.store');

Route::get('/Techniciens/', [TechnicienController::class, 'show'])->name('techniciens.show');

Route::get('/Techniciens/{id}/edit', [TechnicienController::class, 'edit'])->name('techniciens.edit');

Route::put('/Techniciens/', [TechnicienController::class, 'update'])->name('techniciens.update');

Route::delete('/Techniciens/{id}', [TechnicienController::class, 'destroy'])->name('techniciens.destroy');



Route::get('/Vehicles', [VehicleController::class, 'index'])->name('vehicles.index');

Route::get('/Vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');

Route::post('/Vehicles', [VehicleController::class, 'store'])->name('vehicles.store');

Route::get('/Vehicles/', [VehicleController::class, 'show'])->name('vehicles.show');

Route::get('/Vehicles/{id}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');

Route::put('/Vehicles/', [VehicleController::class, 'update'])->name('vehicles.update');

Route::delete('/Vehicles/{id}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');



Route::get('/Reparations', [ReparationController::class, 'index'])->name('reparations.index');

Route::get('/Reparations/create', [ReparationController::class, 'create'])->name('reparations.create');

Route::post('/Reparations', [ReparationController::class, 'store'])->name('reparations.store');

Route::get('/Reparations/{id}', [ReparationController::class, 'show'])->name('reparations.show');

Route::get('/Reparations/edit', [ReparationController::class, 'edit'])->name('reparations.edit');

Route::put('/Reparations/{id}', [ReparationController::class, 'update'])->name('reparations.update');

Route::delete('/Reparations/{id}', [ReparationController::class, 'destroy'])->name('reparations.destroy');



Route::middleware(['auth',])->group(function () {

    Route::get('/admin', function () {
        return view('admin.landing_page');
    })->name('home');


    Route::resource('reparations', ReparationController::class);
    Route::resource('techniciens', TechnicienController::class);
    Route::resource('vehicles', VehicleController::class);
});
