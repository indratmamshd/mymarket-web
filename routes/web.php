<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProductRecipeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ProfitSimulationController;
use App\Http\Controllers\DashboardController;

// Landing page
Route::view('/', 'welcome')->name('landing');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    // Produk & bahan
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('ingredients', IngredientController::class)->except('show');

    // Resep produk
    Route::get('recipes', [ProductRecipeController::class, 'pilih'])->name('recipes.pilih');
    Route::resource('products.recipes', ProductRecipeController::class)
        ->only(['index', 'store', 'edit', 'update', 'destroy'])
        ->shallow();

    // Biaya
    Route::get('expenses', [ExpenseController::class, 'pilih'])->name('expenses.pilih');
    Route::resource('products.expenses', ExpenseController::class)
        ->only(['index', 'store', 'edit', 'update', 'destroy'])
        ->shallow();

    // Pricing
    Route::get('pricing', [PricingController::class, 'pilih'])->name('pricing.pilih');
    Route::get('products/{product}/pricing', [PricingController::class, 'show'])
        ->name('products.pricing.show');
    Route::post('products/{product}/pricing', [PricingController::class, 'store'])
        ->name('products.pricing.store');

 // Simulasi profit
Route::get('simulations', [ProfitSimulationController::class, 'index'])->name('simulations.index');
Route::post('simulations', [ProfitSimulationController::class, 'store'])->name('simulations.store');
Route::delete('simulations/{simulation}', [ProfitSimulationController::class, 'destroy'])->name('simulations.destroy');

    
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route autentikasi Breeze
require __DIR__.'/auth.php';