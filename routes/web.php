<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KbihController;
use App\Http\Controllers\KoperasiController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\PesmaController;
use App\Http\Controllers\StaimaController;
use App\Http\Controllers\TkController;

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

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/list', [LinkController::class, 'index'])->name('list');
Route::get('/create', [LinkController::class, 'create'])->name('create');
Route::post('/links/store', [LinkController::class, 'store'])->name('store');
Route::get('/links/{id}/edit', [LinkController::class, 'edit'])->name('edit');
Route::put('/links/{id}', [LinkController::class, 'update'])->name('update');
Route::delete('/links/{id}', [LinkController::class, 'destroy'])->name('delete');

Route::get('/staima', [StaimaController::class, 'index'])->name('staima');

Route::get('/pesma', [PesmaController::class, 'index'])->name('pesma');

Route::get('/tk', [TkController::class, 'index'])->name('tk');

Route::get('/kbih', [KbihController::class, 'index'])->name('kbih');

Route::get('/koperasi', [KoperasiController::class, 'index'])->name('koperasi');