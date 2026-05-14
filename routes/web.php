<?php

use App\Http\Controllers\LayerController;
use App\Http\Controllers\LayupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/suppliers');

Route::middleware('auth')->scopeBindings()->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::resource('suppliers', SupplierController::class);
    Route::get('/suppliers/{supplier}/export', [SupplierController::class, 'export'])->name('suppliers.export');
    Route::post('/suppliers/{supplier}/import', [SupplierController::class, 'import'])->name('suppliers.import');
    Route::post('/suppliers/{supplier}/import/preview', [SupplierController::class, 'previewImport'])->name('suppliers.import.preview');
    Route::get('/suppliers/{supplier}/import/conflicts', [SupplierController::class, 'conflictResolution'])->name('suppliers.import.conflicts');
    Route::post('/suppliers/{supplier}/import/resolve', [SupplierController::class, 'resolveImport'])->name('suppliers.import.resolve');

    Route::resource('suppliers.layups', LayupController::class);
    Route::post('/suppliers/{supplier}/layups/{layup}/duplicate', [LayupController::class, 'duplicate'])->name('suppliers.layups.duplicate');
    Route::post('/suppliers/{supplier}/layups/{layup}/save-changes', [LayupController::class, 'saveChanges'])->name('suppliers.layups.save-changes');

    Route::post('/suppliers/{supplier}/layups/{layup}/layers', [LayerController::class, 'store'])->name('suppliers.layups.layers.store');
    Route::patch('/suppliers/{supplier}/layups/{layup}/layers/reorder', [LayerController::class, 'reorder'])->name('suppliers.layups.layers.reorder');
    Route::put('/suppliers/{supplier}/layups/{layup}/layers/{layer}', [LayerController::class, 'update'])->name('suppliers.layups.layers.update');
    Route::delete('/suppliers/{supplier}/layups/{layup}/layers/{layer}', [LayerController::class, 'destroy'])->name('suppliers.layups.layers.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
