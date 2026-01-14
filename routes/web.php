<?php

use App\Http\Controllers\HomeMentorController;
use App\Http\Controllers\KursusMentorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (Auth::user()->role === 'mentor') {
        return redirect()->route('mentor.dashboardmentor');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Route Group untuk Mentor
Route::middleware(['auth', 'mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/dashboard', [HomeMentorController::class, 'index'])->name('dashboardmentor');
    Route::get('/kursus', [KursusMentorController::class, 'index'])->name('kursus');
    Route::get('/buatkursus', [KursusMentorController::class, 'create'])->name('buatkursus');
    Route::post('/tambahkursus', [KursusMentorController::class, 'store'])->name('tambahkursus');
    Route::get('/kursus/{id}/kelola', [KursusMentorController::class, 'manage'])->name('kelolakursus');
    // Route khusus Manajemen Kelas di dalam Kursus
    Route::get('/kursus/{id}/kelola/kelas', [KursusMentorController::class, 'classes'])->name('kelolakursuskelas');

    // kelas
    Route::post('/kursus/{id}/classes', [ClassController::class, 'store'])->name('mentor.classes.store');
});
require __DIR__ . '/auth.php';
