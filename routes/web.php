<?php

use App\Http\Controllers\BoatController;
use App\Http\Controllers\BoatTypeController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Boat Management Routes (Protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    // Unified Trash
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    
    // Export PDF (before other /boats routes)
    Route::get('/boats/export-pdf', [BoatController::class, 'exportPdf'])->name('boats.exportPdf');
    
    // Boat Trash (before other /boats routes)
    Route::get('/boats/trash', [BoatController::class, 'trash'])->name('boats.trash');
    Route::post('/boats/{id}/restore', [BoatController::class, 'restore'])->name('boats.restore');
    Route::delete('/boats/{id}/force-delete', [BoatController::class, 'forceDelete'])->name('boats.forceDelete');
    Route::delete('/boats/{boat}/remove-photo', [BoatController::class, 'removePhoto'])->name('boats.removePhoto');
    
    // Boats
    Route::get('/boats', [BoatController::class, 'index'])->name('boats.index');
    Route::get('/boats/{boat}', [BoatController::class, 'show'])->name('boats.show');
    Route::post('/boats', [BoatController::class, 'store'])->name('boats.store');
    Route::put('/boats/{boat}', [BoatController::class, 'update'])->name('boats.update');
    Route::delete('/boats/{boat}', [BoatController::class, 'destroy'])->name('boats.destroy');
    
    // Boat Types
    Route::get('/boat-types/trash', [BoatTypeController::class, 'trash'])->name('boat-types.trash');
    Route::post('/boat-types/{id}/restore', [BoatTypeController::class, 'restore'])->name('boat-types.restore');
    Route::delete('/boat-types/{id}/force-delete', [BoatTypeController::class, 'forceDelete'])->name('boat-types.forceDelete');
    
    Route::get('/boat-types', [BoatTypeController::class, 'index'])->name('boat-types.index');
    Route::post('/boat-types', [BoatTypeController::class, 'store'])->name('boat-types.store');
    Route::put('/boat-types/{boatType}', [BoatTypeController::class, 'update'])->name('boat-types.update');
    Route::delete('/boat-types/{boatType}', [BoatTypeController::class, 'destroy'])->name('boat-types.destroy');
});

require __DIR__.'/settings.php';

