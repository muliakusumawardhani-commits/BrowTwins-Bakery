<?php

use Illuminate\Support\Facades\Route;
use App\Models\Produk;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\DashboardController
    as AdminDashboardController;
use App\Http\Controllers\Admin\ProdukController
    as AdminProdukController;
use App\Http\Controllers\Admin\PesananController
    as AdminPesananController;
use App\Http\Controllers\Admin\UserController
    as AdminUserController;
use App\Http\Controllers\Admin\PembayaranController
    as AdminPembayaranController;

use App\Http\Controllers\Management\DashboardController
    as ManagementDashboardController;
use App\Http\Controllers\Management\LaporanPenjualanController;
use App\Http\Controllers\Management\ProdukTerlarisController;
use App\Http\Controllers\Management\MonitoringStokController;
use App\Http\Controllers\Management\PesananTerbaruController;



// =====================================================
// HALAMAN UTAMA
// =====================================================

Route::get('/', function () {
    $produks = Produk::latest()
        ->take(6)
        ->get();

    return view('home', compact('produks'));
})->name('home');


// =====================================================
// PRODUK
// =====================================================

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->name('produk.show');


// =====================================================
// LOGIN
// =====================================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);


// =====================================================
// REGISTER
// =====================================================

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);


// =====================================================
// LOGOUT
// =====================================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// =====================================================
// PROFILE
// =====================================================
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::post('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

});

// =====================================================
// DASHBOARD ADMIN
// =====================================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get(
        '/admin/dashboard',
        [AdminDashboardController::class, 'index']
    )->name('admin.dashboard');

    Route::resource('admin/produk', AdminProdukController::class)
        ->names('admin.produk');

    Route::get('/admin/pesanan', [AdminPesananController::class, 'index'])
        ->name('admin.pesanan.index');

    Route::get('/admin/pesanan/{id}', [AdminPesananController::class, 'show'])
        ->name('admin.pesanan.show');

    Route::patch(
        '/admin/pesanan/{id}/status',
        [AdminPesananController::class, 'updateStatus']
    )->name('admin.pesanan.updateStatus');

    Route::get('/admin/user', [AdminUserController::class, 'index'])
        ->name('admin.user.index');

    Route::get(
        '/admin/pembayaran',
        [AdminPembayaranController::class, 'index']
    )->name('admin.pembayaran.index');

});


// =====================================================
// DASHBOARD MANAGEMENT
// =====================================================

Route::middleware(['auth', 'role:management'])->group(function () {

    // Dashboard Management
    Route::get('/management/dashboard', [
        ManagementDashboardController::class,
        'index'
    ])->name('management.dashboard');

    // Laporan Penjualan
    Route::get('/management/laporan-penjualan', [
        LaporanPenjualanController::class,
        'index'
    ])->name('management.laporan-penjualan');

    // Produk Terlaris
    Route::get('/management/produk-terlaris', [
        ProdukTerlarisController::class,
        'index'
    ])->name('management.produk-terlaris');

    // Monitoring Stok
    Route::get('/management/monitoring-stok', [
        MonitoringStokController::class,
        'index'
    ])->name('management.monitoring-stok');

    // Pesanan Terbaru
    Route::get('/management/pesanan-terbaru', [
        PesananTerbaruController::class,
        'index'
    ])->name('management.pesanan-terbaru');

});


// =====================================================
// KERANJANG DAN CHECKOUT
// =====================================================

Route::middleware('auth')->group(function () {

    // Tampilkan keranjang
    Route::get(
        '/keranjang',
        [KeranjangController::class, 'index']
    )->name('keranjang.index');

    // Tambahkan produk ke keranjang
    Route::post(
        '/keranjang/tambah/{id}',
        [KeranjangController::class, 'tambah']
    )->name('keranjang.tambah');

    // Update jumlah produk
    Route::post(
        '/keranjang/update/{id}',
        [KeranjangController::class, 'update']
    )->name('keranjang.update');

    // Hapus produk dari keranjang
    Route::post(
        '/keranjang/hapus/{id}',
        [KeranjangController::class, 'hapus']
    )->name('keranjang.hapus');

    // Simpan jadwal pickup
    Route::post(
        '/keranjang/jadwal',
        [KeranjangController::class, 'jadwal']
    )->name('keranjang.jadwal');

    // Halaman pilih jadwal pickup
    Route::get(
        '/checkout/pickup',
        [KeranjangController::class, 'pickup']
    )->name('checkout.pickup');

    // Halaman review pesanan
    Route::get(
        '/checkout/review',
        [KeranjangController::class, 'review']
    )->name('checkout.review');

    // Proses pembayaran Midtrans
    Route::post(
        '/checkout/payment',
        [KeranjangController::class, 'buatPembayaran']
    )->name('checkout.payment');

});


// =====================================================
// NOTIFIKASI MIDTRANS
// =====================================================

Route::post('/midtrans/notification', [
    KeranjangController::class,
    'notifikasiMidtrans',
])->name('midtrans.notification');


// =====================================================
// STATUS PEMBAYARAN
// =====================================================

Route::get('/checkout/status/{kode}', [
    KeranjangController::class,
    'statusPembayaran',
])->middleware('auth')->name('checkout.status');