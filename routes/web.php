<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketingController as M;
use App\Http\Controllers\PpicController as P;
use App\Http\Controllers\ProduksiController as PR;
use App\Http\Middleware\Peran;
use Illuminate\Support\Facades\Route;

Route::view('/login', 'login')->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', Peran::class.':marketing'])->group(function () {
    Route::get('/', [M::class, 'dashboard'])->name('dashboard');
    Route::get('/pelanggan', [M::class, 'pelanggan'])->name('pelanggan');
    Route::post('/pelanggan', [M::class, 'simpanPelanggan'])->name('pelanggan.simpan');
    Route::get('/pelanggan/{id}/ubah', [M::class, 'editPelanggan'])->name('pelanggan.edit');
    Route::put('/pelanggan/{id}', [M::class, 'updatePelanggan'])->name('pelanggan.update');
    Route::get('/pesanan', [M::class, 'pesanan'])->name('pesanan');
    Route::get('/pesanan/baru', [M::class, 'form'])->name('pesanan.baru');
    Route::post('/pesanan', [M::class, 'simpan'])->name('pesanan.simpan');
    Route::get('/pesanan/{id}/ubah', [M::class, 'form'])->name('pesanan.ubah');
    Route::put('/pesanan/{id}', [M::class, 'simpan'])->name('pesanan.perbarui');
    Route::put('/pesanan/{id}/batal', [M::class, 'batal'])->name('pesanan.batal');
    Route::get('/monitoring', [M::class, 'monitoring'])->name('monitoring');
});

Route::middleware(['auth', Peran::class.':ppic'])->prefix('ppic')->name('ppic.')->group(function () {
    Route::get('/dashboard', [P::class, 'dashboard'])->name('dashboard');
    Route::get('/antrean', [P::class, 'antrean'])->name('antrean');
    Route::get('/antrean/{id}/cetak-spk', [P::class, 'cetakSpk'])
    ->name('cetak-spk');
    Route::put('/antrean/{id}/serahkan-spk', [P::class, 'serahkanSpk'])
        ->name('serahkan-spk');
});

Route::middleware(['auth', Peran::class.':kepala_bagian'])
    ->prefix('produksi')
    ->name('produksi.')
    ->group(function () {
        Route::get('/dashboard', [PR::class, 'dashboard'])
            ->name('dashboard');
    Route::put('/pekerjaan/{id}', [PR::class, 'update'])
    ->name('pekerjaan.update');
    Route::get('/pekerjaan', [PR::class, 'pekerjaan'])
    ->name('pekerjaan');
    Route::get('/riwayat', [PR::class, 'riwayat'])
    ->name('riwayat');
});