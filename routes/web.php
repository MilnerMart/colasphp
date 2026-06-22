<?php

use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/colas');

Route::prefix('colas')->name('queues.')->controller(QueueController::class)->group(function (): void {
    Route::get('/', 'index')->name('index');
    Route::post('/crear', 'create')->name('create');
    Route::post('/insertar', 'store')->name('store');
    Route::delete('/eliminar-frente', 'dequeue')->name('dequeue');
    Route::delete('/vaciar', 'clear')->name('clear');
});
