<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDestinationController;
use App\Http\Controllers\DestinationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinasi/{destination}', [DestinationController::class, 'show'])->name('destinations.show');

Route::get('/daftar-kunjungan', [DestinationController::class, 'bookmarks'])->name('destinations.bookmarks');
Route::post('/daftar-kunjungan/{destination}/toggle', [DestinationController::class, 'toggleBookmark'])->name('destinations.bookmark.toggle');
Route::delete('/daftar-kunjungan', [DestinationController::class, 'clearBookmarks'])->name('destinations.bookmarks.clear');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
        Route::get('/', [AdminDestinationController::class, 'dashboard'])->name('dashboard');
        Route::resource('destinations', AdminDestinationController::class)->except(['show']);
    });
});
