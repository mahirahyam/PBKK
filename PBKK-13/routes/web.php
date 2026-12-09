<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
Route::get('/', [HelloController::class, 'index'])->name('home');
Route::get('/halo/{nama?}', [HelloController::class, 'index'])->name('halo');
