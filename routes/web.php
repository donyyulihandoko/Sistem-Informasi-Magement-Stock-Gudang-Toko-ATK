<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::controller(ItemController::class)->middleware(['auth'])->group(function(){
    Route::get('/items', 'index')->name('items.index');
    Route::get('/items/create', 'create')->name('items.create');
    Route::post('/items', 'store')->name('items.store');
    Route::get('/items/{item}', 'show')->name('items.show');
    Route::get('/items/{item}/edit', 'edit')->name('items.edit');
    Route::put('/items/{item}', 'update')->name('items.update');
});

Route::controller(StockMovementController::class)->middleware('auth')->group(function () {
    Route::get('/stock-movements',  'index')->name('stock-movements.index');
    Route::get('/stock-movements/create', 'create')->name('stock-movements.create');
    Route::post('/stock-movements', 'store')->name('stock-movements.store');
    Route::get('stock-movements/recap', 'recap')->name('stock-movements.recap');
});