<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\CustomerPembayaranController;

Route::get('/', fn () => view('tampilan.dashboard'));

Route::get('/dashboard', fn () => view('tampilan.dashboard'));

Route::get('/login', fn () => view('tampilan.login'));
// HALAMAN KASIR
Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');

// FORM PROSES PEMBAYARAN (BUAT ORDER DARI KERANJANG SESSION)
Route::post('/kasir', [KasirController::class, 'prosesForm'])->name('kasir.store');

// ===== API KERANJANG (SESSION) =====
Route::get('/kasir/cart',            [KasirController::class, 'dataKeranjang'])->name('kasir.cart.data');
Route::post('/kasir/cart/tambah',    [KasirController::class, 'tambahKeKeranjang'])->name('kasir.cart.tambah');
Route::post('/kasir/cart/kurang',    [KasirController::class, 'kurangKeranjang'])->name('kasir.cart.kurang');
Route::delete('/kasir/cart/hapus',   [KasirController::class, 'hapusDariKeranjang'])->name('kasir.cart.hapus');
Route::post('/kasir/cart/kosongkan', [KasirController::class, 'kosongkanKeranjang'])->name('kasir.cart.kosongkan');
Route::get('/customer/layar', [CustomerPembayaranController::class, 'layar']);            // pakai ?layar=utama
Route::get('/customer/order/{orderNo}', [CustomerPembayaranController::class, 'halaman']); // opsional
Route::get('/api/public/display/{code}', [CustomerPembayaranController::class, 'dataDisplay']);
Route::get('/api/public/order/{orderNo}', [CustomerPembayaranController::class, 'dataPublik']);


// ===== LAYAR CUSTOMER =====
Route::get('/pembayaran', [CustomerPembayaranController::class, 'layar'])
    ->name('customer.pembayaran.live');

Route::get('/kasir/orders/{order}', [KasirController::class, 'show'])
    ->name('kasir.orders.show');