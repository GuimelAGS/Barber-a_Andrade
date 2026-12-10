<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/login', [AuthController::class, 'show'])->name('login');

Route::post('/cliente/login', [AuthController::class, 'clientLogin'])
    ->middleware('throttle:10,1')
    ->name('cliente.login');

Route::post('/barbero/login', [AuthController::class, 'barberLogin'])
    ->middleware('throttle:10,1')
    ->name('barbero.login');

Route::get('/tarjeta/{token}', [AuthController::class, 'card'])->name('cliente.tarjeta');

Route::middleware('auth')->group(function () {
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');
    Route::post('/panel/barberos', [PanelController::class, 'storeBarber'])->name('barberos.store');
    Route::post('/panel/clientes', [PanelController::class, 'store'])->name('clientes.store');
    Route::post('/panel/clientes/{client}/sello', [PanelController::class, 'stamp'])->name('clientes.stamp');
    Route::post('/panel/clientes/{client}/canjear', [PanelController::class, 'redeem'])->name('clientes.redeem');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});