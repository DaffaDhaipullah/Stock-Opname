<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MerkController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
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
    Route::group(['middleware'  => 'CheckRole:admin,barista'], function () {
        Route::get('/', [HomeController::class, 'index']);
        Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
        Route::resource('/barang', BarangController::class);
        Route::resource('/kategori', KategoriController::class);
        Route::resource('/merk', MerkController::class);

        Route::get('/penyesuaian', [StockAdjustmentController::class, 'index'])->name('penyesuaian.index');
        Route::get('/penyesuaian/create', [StockAdjustmentController::class, 'create'])->name('penyesuaian.create');
        Route::post('/penyesuaian', [StockAdjustmentController::class, 'store'])->name('penyesuaian.store');
        Route::delete('/penyesuaian/{id}', [StockAdjustmentController::class, 'destroy'])->name('penyesuaian.destroy');

    });

    Route::group(['middleware'  => 'CheckRole:admin'], function () {
        Route::get('/get-data-barang', [StockOpnameController::class, 'getDataBarang']);
        Route::get('/stock-opname/index', [StockOpnameController::class, 'index'])->name('stock_opname.index');
        Route::get('/stock-opname', [StockOpnameController::class, 'create'])->name('stock_opname.create');
        Route::post('/stock-opname/store', [StockOpnameController::class, 'store'])->name('stock_opname.store');
        Route::get('/stock-opname/{id}', [StockOpnameController::class, 'show'])->name('stock-opname.show');
        Route::get('/stock-opname/pdf/{id}', [StockOpnameController::class, 'exportPdf'])->name('stock_opname.pdf');
        Route::get('/stock-opname/pdf/{id}', [StockOpnameController::class, 'exportPdf'])->name('stock_opname.pdf');


    });
});
