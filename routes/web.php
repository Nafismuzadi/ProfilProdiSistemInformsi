<?php

use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\LecturerController;
use App\Http\Controllers\Site\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/dosen', [LecturerController::class, 'index'])->name('lecturers.index');
Route::get('/dosen/{slug}', [LecturerController::class, 'show'])->name('lecturers.show');

Route::get('/prodi', StudyProgramController::class)->name('prodi');
