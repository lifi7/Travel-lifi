<?php

use App\Http\Controllers\ArmadaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\beritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\RuteController;
use App\Http\Controllers\transaksiController;
use App\Http\Controllers\UserController;


Route::middleware('guest')->group(function () {
    Route::get('/',[FrontController::class, 'index'])->name('beranda');
    Route::get('/sign-in', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/sign-up', [AuthController::class, 'showSignUpForm'])->name('signup');
    Route::post('/sign-up', [AuthController::class, 'signUp'])->name('signup.submit');
    Route::post('/sign-in', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('verify.otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp.submit');
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->name('password.email');
    Route::get('/reset-password', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

 
});
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::group(['middleware' => ['auth', 'check_role:user']], function () {
        Route::get('/beranda',[FrontController::class, 'index'])->name('home');
        Route::get('/pemesanan', function () {
            return view('user.pemesanan');
        })->name('pemesanan');
        Route::get('riwayat-pemesanan', [FrontController::class, 'indexRiwayat'])->name('pesanan.index');
        Route::delete('riwayat-pemesanan/{id}', [FrontController::class, 'destroyPesanan'])->name('pesanan.destroy');
        Route::get('/form_travel',[PesananController::class, 'index'] )->name('pemesanan_travel');
        Route::get('/form_barang',[PesananController::class, 'indexBarang'] )->name('pemesanan_barang');
        Route::post('/pesanan_barang', [PesananController::class, 'storeBarang'])->name('pesanan_barang.store');
        Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
        Route::get('/detail_pesanan/{id}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::get('/checkout-success', [PesananController::class, 'paymentSuccess'])->name('checkout.success');
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile/update', [ProfileController::class, 'update'])->name('user.profile.update');
        Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('user.profile.password');
        Route::get('/berita', [beritaController::class, 'index'])->name('berita.index');
        Route::get('/invoice/{id}', [FrontController::class, 'showInvoice'])->name('invoice.show');
    });
});
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::group(['middleware' => ['auth', 'check_role:admin']], function () {
     Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');
     Route::resource('admin/users', UserController::class);
     Route::resource('admin/armadas', ArmadaController::class);
     Route::resource('admin/drivers', DriverController::class);
     Route::resource('admin/rutes', RuteController::class);
     Route::resource('admin/transaksis', transaksiController::class);
     Route::get('admin/transaksis/invoice/{id}', [transaksiController::class, 'showInvoice'])->name('invoice');
     Route::resource('admin/beritas', beritaController::class);
     Route::get('admin/profil', [ProfileController::class, 'indexProfile'])->name('admin.profile.index');
     Route::put('/profil/update', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::put('/profil/password', [ProfileController::class, 'changePassword'])->name('admin.profile.password');
// landing page
    Route::get('/admin/abouts', [FrontController::class, 'indexAbout'])->name('abouts.index');
    Route::get('/admin/abouts/create', [FrontController::class, 'createAbout'])->name('abouts.create');
    Route::post('/admin/abouts', [FrontController::class, 'storeAbout'])->name('abouts.store');
    Route::get('/admin/abouts/{id}/edit', [FrontController::class, 'editAbout'])->name('abouts.edit');
    Route::put('/admin/abouts/{id}', [FrontController::class, 'updateAbout'])->name('abouts.update');
    Route::delete('/admin/abouts/{id}', [FrontController::class, 'destroyAbout'])->name('abouts.destroy');
    Route::get('/admin/abouts/{id}/show', [FrontController::class, 'showAbout'])->name('abouts.show');
    Route::get('admin/caras', [FrontController::class, 'indexOrder'])->name('caras.index');
    Route::get('admin/caras/create', [FrontController::class, 'createOrder'])->name('caras.create');
    Route::post('admin/caras', [FrontController::class, 'storeOrder'])->name('caras.store');
    Route::get('admin/caras/{id}/edit', [FrontController::class, 'editOrder'])->name('caras.edit');
    Route::put('admin/caras/{id}', [FrontController::class, 'updateOrder'])->name('caras.update');
    Route::delete('admin/caras/{id}', [FrontController::class, 'destroyOrder'])->name('caras.destroy');
    Route::get('admin/caras/{id}/show', [FrontController::class, 'showOrder'])->name('caras.show');
    Route::get('admin/faqs', [FrontController::class, 'indexFAQ'])->name('faqs.index');
    Route::get('admin/faqs/create', [FrontController::class, 'createFAQ'])->name('faqs.create');
    Route::post('admin/faqs', [FrontController::class, 'storeFAQ'])->name('faqs.store');
    Route::get('admin/faqs/{id}/edit', [FrontController::class, 'editFAQ'])->name('faqs.edit');
    Route::put('admin/faqs/{id}', [FrontController::class, 'updateFAQ'])->name('faqs.update');
    Route::delete('admin/faqs/{id}', [FrontController::class, 'destroyFAQ'])->name('faqs.destroy');
    Route::get('admin/faqs/{id}/show', [FrontController::class, 'showFAQ'])->name('faqs.show');
     Route::get('admin/pakets', [RuteController::class, 'indexPaket'])->name('pakets.index');
     Route::get('admin/pakets/create', [RuteController::class, 'createPaket'])->name('pakets.create');
     Route::post('admin/pakets', [RuteController::class, 'storePaket'])->name('pakets.store');
     Route::get('admin/pakets/{id}/edit', [RuteController::class, 'editPaket'])->name('pakets.edit');
     Route::put('admin/pakets/{id}', [RuteController::class, 'updatePaket'])->name('pakets.update');
     Route::delete('admin/pakets/{id}', [RuteController::class, 'destroyPaket'])->name('pakets.destroy');
     Route::get('admin/pakets/{id}/show', [RuteController::class, 'showPaket'])->name('pakets.show');
     Route::get('admin/transaksis/export/{tglawal}/{tglakhir}', [transaksiController::class, 'exportTransaksi'])->name('transaksis.export');
    });
});
