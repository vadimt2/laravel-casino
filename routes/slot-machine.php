<?php

use App\Http\Controllers\SlotMachineController;

Route::get('/', [SlotMachineController::class, 'show'])->name('home');
Route::post('/slot-machine/roll', [SlotMachineController::class, 'roll'])->name('slot-machine.roll');
Route::post('/slot-machine/cash-out', [SlotMachineController::class, 'cashOut'])->name('slot-machine.cash-out');
Route::post('/slot-machine/clear-session', [SlotMachineController::class, 'clearSession'])
    ->name('slot-machine.clear-session');