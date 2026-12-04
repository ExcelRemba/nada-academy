<?php

use App\Http\Controllers\Pengelola\PengendaliAutentikasi as PengendaliLoginAdmin;
use App\Http\Controllers\Pengelola\PengendaliKursus as PengendaliKursusAdmin;
use App\Http\Controllers\Pengelola\PengendaliPendaftaran as PengendaliPendaftaranAdmin;
use App\Http\Controllers\PengendaliKursus;
use App\Http\Controllers\PengendaliPendaftaran;
use Illuminate\Support\Facades\Route;

Route::get('/', [PengendaliKursus::class, 'home'])
    ->name('home');

Route::get('/courses', [PengendaliKursus::class, 'index'])
    ->name('courses.index');

Route::get('/courses/{course}', [PengendaliKursus::class, 'show'])
    ->name('courses.show');

Route::post('/courses/{course}/registrations', [PengendaliPendaftaran::class, 'store'])
    ->name('registrations.store');

Route::prefix('admin')->group(function (): void {
    Route::get('/login', [PengendaliLoginAdmin::class, 'create'])
        ->name('login');

    Route::post('/login', [PengendaliLoginAdmin::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('admin.login.store');

    Route::get('/dashboard', [PengendaliPendaftaranAdmin::class, 'index'])
        ->middleware(['auth', 'can:access-admin'])
        ->name('admin.dashboard');

    Route::patch('/registrations/{registration}', [PengendaliPendaftaranAdmin::class, 'update'])
        ->middleware(['auth', 'can:access-admin'])
        ->name('admin.registrations.update');

    Route::get('/courses/create', [PengendaliKursusAdmin::class, 'create'])
        ->middleware(['auth', 'can:access-admin'])
        ->name('admin.courses.create');

    Route::post('/courses', [PengendaliKursusAdmin::class, 'store'])
        ->middleware(['auth', 'can:access-admin'])
        ->name('admin.courses.store');

    Route::get('/courses', [PengendaliKursusAdmin::class, 'index'])
        ->middleware(['auth', 'can:access-admin'])
        ->name('admin.courses.index');

    Route::get('/courses/{course}/edit', [PengendaliKursusAdmin::class, 'edit'])
        ->middleware(['auth', 'can:access-admin'])
        ->name('admin.courses.edit');

    Route::patch('/courses/{course}', [PengendaliKursusAdmin::class, 'update'])
        ->middleware(['auth', 'can:access-admin'])
        ->name('admin.courses.update');

    Route::delete('/courses/{course}/foto-kegiatan/{photo}', [PengendaliKursusAdmin::class, 'deleteActivityPhoto'])
        ->middleware(['auth', 'can:access-admin'])
        ->name('admin.courses.activity-photos.destroy');

    Route::delete('/courses/{course}', [PengendaliKursusAdmin::class, 'destroy'])
        ->middleware(['auth', 'can:access-admin'])
        ->name('admin.courses.destroy');

    Route::post('/logout', [PengendaliLoginAdmin::class, 'destroy'])
        ->middleware('auth')
        ->name('admin.logout');
});
