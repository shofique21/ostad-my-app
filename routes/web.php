<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonarController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/donars', [DonarController::class, 'index'])->name('donars.index');

    // Route::get('/recipients', [RecipientController::class, 'index'])->name('recipients.index');

    // Route::get('/blood-inventory', [BloodInventoryController::class, 'index'])->name('blood-inventory.index');

});

require __DIR__.'/auth.php';
