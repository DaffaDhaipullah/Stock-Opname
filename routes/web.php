<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MerkController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\CekPelaporanController;
use App\Http\Controllers\PelaporanMasukController;
use App\Http\Controllers\TambahPelaporanController;
use App\Http\Controllers\PelaporanSelesaiController;
use App\Http\Controllers\LaporanInventarisController;
use App\Http\Controllers\LaporanPerbaikanController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\StockAdjustmentController;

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



Auth::routes();
Route::middleware('auth')->group(function () {
    Route::group(['middleware'  => 'CheckRole:admin,user'], function () {
        Route::get('/', [HomeController::class, 'index']);
        Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

        Route::resource('/barang', BarangController::class);
        Route::resource('/kategori', KategoriController::class);
        Route::resource('/merk', MerkController::class);
        Route::resource('/lokasi', LokasiController::class);

        Route::get('/pelaporan-selesai/cetak-laporan/{id}', [PelaporanSelesaiController::class, 'cetakLaporan']);
        Route::get('/pelaporan-selesai', [PelaporanSelesaiController::class, 'index']);
    });

    Route::group(['middleware'  => 'CheckRole:admin'], function () {
        Route::get('/pelaporan-masuk', [PelaporanMasukController::class, 'index']);
        Route::get('/pelaporan-masuk/detail/{id}', [PelaporanMasukController::class, 'detail']);
        Route::put('/pelaporan-masuk/detail/{pelaporan:id}/perbaiki', [PelaporanMasukController::class, 'perbaiki']);
        Route::put('/pelaporan-masuk/detail/{pelaporan:id}/selesai', [PelaporanMasukController::class, 'selesai']);

        Route::get('/laporan-inventaris', [LaporanInventarisController::class, 'index']);
        Route::get('/laporan-inventaris/laporan', [LaporanInventarisController::class, 'cetakLaporan']);

        Route::get('/laporan-perbaikan', [LaporanPerbaikanController::class, 'index']);
        Route::get('/laporan-perbaikan/laporan', [LaporanPerbaikanController::class, 'cetakLaporan']);
    });

    Route::group(['middleware'  => 'CheckRole:user'], function () {
        Route::get('/tambah-pelaporan', [TambahPelaporanController::class, 'index']);
        Route::get('/get-data-barang', [TambahPelaporanController::class, 'getDataBarang']);
        Route::post('/tambah-pelaporan', [TambahPelaporanController::class, 'store']);

        Route::get('/penyesuaian', [StockAdjustmentController::class, 'index'])->name('penyesuaian.index');
        Route::get('/penyesuaian/create', [StockAdjustmentController::class, 'create'])->name('penyesuaian.create');
        Route::post('/penyesuaian', [StockAdjustmentController::class, 'store'])->name('penyesuaian.store');
        Route::delete('/penyesuaian/{id}', [StockAdjustmentController::class, 'destroy'])->name('penyesuaian.destroy');



        Route::get('/cek-pelaporan', [CekPelaporanController::class, 'index']);
        Route::get('/cek-pelaporan/detail/{id}', [CekPelaporanController::class, 'detail']);
        Route::post('/cek-pelaporan/detail/{id}', [CekPelaporanController::class, 'store']);

        Route::get('/get-data-barang', [StockOpnameController::class, 'getDataBarang']);
        Route::get('/stock-opname/index', [StockOpnameController::class, 'index'])->name('stock_opname.index');
        Route::get('/stock-opname', [StockOpnameController::class, 'create'])->name('stock_opname.create');
        Route::post('/stock-opname/store', [StockOpnameController::class, 'store'])->name('stock_opname.store');
        Route::get('/stock-opname/{id}', [StockOpnameController::class, 'show'])->name('stock-opname.show');

    });
});
