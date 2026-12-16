<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware((Admin::class))->group(function(){
   Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
   Route::patch('/reports/status/{report}', [ReportController::class, 'statusUpdate'])->name('reports.status.update');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/index', function () {
        return view('index');
    });
Route::get('/second', function () {
    return view('second');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/home', [MainController::class, 'showIndex'])->name('home');
    Route::get('/array', [MainController::class, 'showArray'])->name('array');
    Route::get('/arrayS', [MainController::class, 'shuffleArray'])->name('shuffleArray');
    Route::get('/arraySo', [MainController::class, 'sortArray'])->name('sortArray');
    Route::get('/arrayF', [MainController::class, 'filterArray'])->name('filterArray');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
});

require __DIR__.'/auth.php';
