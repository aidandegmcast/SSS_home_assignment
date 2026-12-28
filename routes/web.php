<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\MyListingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [CarController::class, 'index'])->name('default');
Route::get('cars/my-listings', [MyListingsController::class, 'index'])->name('my-listings.index');

Route::get('cars', [CarController::class, 'index'])->name('cars.index');
Route::get('cars/create', [CarController::class, 'create'])->name('cars.create');
Route::post('cars', [CarController::class, 'store'])->name('cars.store');
Route::get('cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit');
Route::get('cars/{car}/{slug?}', [CarController::class, 'show'])->name('cars.show');
Route::put('cars/{car}', [CarController::class, 'update'])->name('cars.update');
Route::delete('cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');