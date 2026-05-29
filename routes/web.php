<?php

use App\Http\Controllers\pageController;
use App\Http\Controllers\PointsController;
use App\Http\Controllers\polygonsController;
use App\Http\Controllers\polylinesController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

Route::get('/', [pageController::class, 'landingpage'])->name('home');
Route::get('/peta', [pageController::class, 'peta'])->middleware(['auth', 'verified'])->name('peta');

Route::get('/tabel',[pageController::class, 'table'])->name('tabel');

Route::post('/point/store', [PointsController::class, 'store'])->name('point.store');
// delete points
Route::delete('/delete-point/{id}', [PointsController::class, 'destroy'])->name('point.delete');
// edit points
Route::get('/edit-point/{id}', [PointsController::class, 'edit'])->name('point.edit');
// update points
Route::patch('/update-point/{id}', [PointsController::class, 'update'])->name('point.update');

// polylines
Route::post('/polyline/store', [polylinesController::class, 'store'])->name('polyline.store');
// delete polylines
Route::delete('/delete-polyline/{id}', [polylinesController::class, 'destroy'])->name('polyline.delete');
// edit polylines
Route::get('/edit-polyline/{id}', [polylinesController::class, 'edit'])->name('polyline.edit');
// update polylines
Route::patch('/update-polyline/{id}', [polylinesController::class, 'update'])->name('polyline.update');

// polygons
Route::post('/polygon/store', [polygonsController::class, 'store'])->name('polygon.store');
// delete polygons
Route::delete('/delete-polygon/{id}', [polygonsController::class, 'destroy'])->name('polygon.delete');
// edit polygons
Route::get('/edit-polygon/{id}', [polygonsController::class, 'edit'])->name('polygon.edit');
// update polygons
Route::patch('/update-polygon/{id}', [polygonsController::class, 'update'])->name('polygon.update');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';
