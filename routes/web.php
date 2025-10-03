<?php

use App\Http\Controllers\ClientesController;
use App\Http\Controllers\CreditosController;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('clientes')->controller(ClientesController::class)->group(function () {
    Route::get('/', 'index')->name('clientes.index');
    Route::view('add', 'clientes.create')->name('clientes.create');
    Route::post('/', 'store')->name('clientes.store');
    Route::get('/{id}/edit', 'edit')->name('clientes.edit');
    Route::put('/{id}', 'update')->name('clientes.update');
    Route::delete('/{id}', 'destroy')->name('clientes.destroy');
});

Route::prefix('creditos')->controller(CreditosController::class)->group(function () {
    Route::get('/', 'index')->name('creditos.index');
    Route::get('create', 'create')->name('creditos.create');
    Route::post('/', 'store')->name('creditos.store');
    Route::get('/{id}', 'show')->name('creditos.show');
    Route::get('/{id}/edit', 'edit')->name('creditos.edit');
    Route::put('/{id}', 'update')->name('creditos.update');
    Route::delete('/{id}', 'destroy')->name('creditos.destroy');
});