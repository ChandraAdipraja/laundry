<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\DetailController;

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
    return view('welcome');
});

Route::get('/history',[HistoryController::class, 'index'])->name('history');
Route::get('/history/search',[HistoryController::class, 'search'])->name('search');

Route::get('/login',[LoginController::class, 'showLoginForm'])->name('login');
Route::post('/logout',[LoginController::class, 'logout'])->name('logout');
Route::post('/login',[LoginController::class, 'login']);

Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');

Route::get('/transaksi',[TransaksiController::class, 'index'])->name('transaksi');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/transaksi/create',[TransaksiController::class, 'create'])->name('transaksi.create');
Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
Route::put('/transaksi/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

Route::middleware(['role:Administrator'])->group(function () {    

    Route::get('/petugas',[PetugasController::class, 'index'])->name('petugas');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::get('/petugas/create',[PetugasController::class, 'create'])->name('petugas.create');
    Route::get('/petugas/{id}/edit', [PetugasController::class, 'edit'])->name('petugas.edit');
    Route::put('/petugas/{id}', [PetugasController::class, 'update'])->name('petugas.update');
    Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');

    Route::get('/pembayaran',[PembayaranController::class, 'index'])->name('pembayaran');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/create',[PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::get('/pembayaran/{id}/edit', [PembayaranController::class, 'edit'])->name('pembayaran.edit');
    Route::put('/pembayaran/{id}', [PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::delete('/pembayaran/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

    Route::get('/layanan',[LayananController::class, 'index'])->name('layanan');
    Route::post('/layanan', [LayananController::class, 'store'])->name('service.store');
    Route::get('/layanan/create',[LayananController::class, 'create'])->name('service.create');
    Route::get('/layanan/{id}/edit', [layananController::class, 'edit'])->name('service.edit');
    Route::put('/layanan/{id}', [layananController::class, 'update'])->name('service.update');
    Route::delete('/layanan/{id}', [LayananController::class, 'destroy'])->name('service.destroy');

    Route::get('/transaksi/{id}/detail', [TransaksiController::class, 'detail'])->name('transaksi.detail');
});

Route::middleware(['role:Petugas'])->group(function () {

    
});

