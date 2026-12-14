
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboard;
use App\Http\Controllers\Pengelola\DashboardController as PengelolaDashboard;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CustomerController;

use App\Http\Controllers\Pelanggan\CartController;
use App\Http\Controllers\Pelanggan\CheckoutController;
use App\Http\Controllers\Pelanggan\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Pengelola\ProductController as PengelolaProductController;
use App\Http\Controllers\Pengelola\CustomerController as PengelolaCustomerController;
use App\Http\Controllers\Pengelola\TransactionController;
use App\Http\Controllers\Pengelola\SalesReportController;
use App\Http\Controllers\Pelanggan\PaymentController as PelangganPaymentController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\GuestCartController;
use App\Http\Controllers\ProfileController;

// HALAMAN UTAMA TOKO (TANPA LOGIN)
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])
    ->name('home');

// KERANJANG PENGUNJUNG
Route::get('/keranjang', [GuestCartController::class, 'index'])
    ->name('guest.cart.index');

Route::post('/keranjang', [GuestCartController::class, 'store'])
    ->name('guest.cart.store');

Route::delete('/keranjang/{id}', [GuestCartController::class, 'destroy'])
    ->name('guest.cart.destroy');

// LOGIN DAN REGISTER
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});


// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// PROFIL SEMUA ROLE
Route::middleware('auth')->group(function () {

    // Halaman profil
    Route::get('/profil', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Simpan perubahan profil
    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Halaman ganti password
    Route::get('/profil/password', [ProfileController::class, 'password'])
        ->name('profile.password');

    // Proses ganti password
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');
});

// FITUR ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboard::class, 'index'])
            ->name('dashboard');

        Route::resource('categories', CategoryController::class);

        Route::resource('products', ProductController::class);

        Route::resource('customers', CustomerController::class);
        // PEMBAYARAN
        Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/{payment}', [\App\Http\Controllers\Admin\PaymentController::class, 'show'])
            ->name('payments.show');

        Route::put('/payments/{payment}', [\App\Http\Controllers\Admin\PaymentController::class, 'update'])
            ->name('payments.update');


        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::put('/orders/{order}', [AdminOrderController::class, 'update'])
            ->name('orders.update');

        // PENGIRIMAN
        Route::get('/shipments', [ShipmentController::class, 'index'])
            ->name('shipments.index');

        Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
            ->name('shipments.show');

        Route::post('/orders/{order}/shipment', [ShipmentController::class, 'store'])
            ->name('shipments.store');

        Route::put('/shipments/{shipment}', [ShipmentController::class, 'update'])
            ->name('shipments.update');
    });



// FITUR PELANGGAN
Route::prefix('pelanggan')
    ->name('pelanggan.')
    ->middleware(['auth', 'role:pelanggan'])
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [PelangganDashboard::class, 'index'])
            ->name('dashboard');

        // KATALOG
        Route::get('/katalog', [CartController::class, 'catalog'])
            ->name('catalog');

        // KERANJANG
        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart.index');

        Route::post('/cart', [CartController::class, 'store'])
            ->name('cart.store');

        Route::put('/cart/{cartItem}', [CartController::class, 'update'])
            ->name('cart.update');

        Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])
            ->name('cart.destroy');

        // CHECKOUT
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout.index');

        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        // RIWAYAT PESANAN
        Route::get('/pesanan', [OrderController::class, 'index'])
            ->name('orders.index');

        // DETAIL PESANAN
        Route::get('/pesanan/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        // PEMBAYARAN
        Route::get('/pesanan/{order}/pembayaran', [
            PelangganPaymentController::class,
            'show'
        ])->name('payments.show');

        Route::post('/pesanan/{order}/pembayaran', [
            PelangganPaymentController::class,
            'upload'
        ])->name('payments.upload');

        // CETAK STRUK PEMBAYARAN
        Route::get('/pesanan/{order}/struk', [
            PelangganPaymentController::class,
            'receipt'
        ])->name('payments.receipt');
    });



// FITUR PENGELOLA
Route::prefix('pengelola')
    ->name('pengelola.')
    ->middleware(['auth', 'role:pengelola'])
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [PengelolaDashboard::class, 'index'])
            ->name('dashboard');

        // DATA PRODUK
        Route::get('/products', [PengelolaProductController::class, 'index'])
            ->name('products.index');

        // DATA PELANGGAN
        Route::get('/customers', [PengelolaCustomerController::class, 'index'])
            ->name('customers.index');

        // DATA TRANSAKSI
        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

        Route::get('/transactions/{order}', [TransactionController::class, 'show'])
            ->name('transactions.show');

        // LAPORAN PENJUALAN
        Route::get('/sales-report', [SalesReportController::class, 'index'])
            ->name('sales-report.index');
    });
