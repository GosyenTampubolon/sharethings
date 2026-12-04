
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemDetailController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\OwnerRentalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\RentalProcessController;
use App\Http\Controllers\MyRentalController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/barang/{item:slug}', [ItemDetailController::class, 'show'])
    ->name('items.show');

// Register dan Login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Route pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

    // Barang
    Route::resource('items', ItemController::class)->except(['show']);

    // Penyewaan
    Route::post('/barang/{item:slug}/sewa', [RentalController::class, 'store'])
        ->name('rentals.store');

    Route::get('/my-rentals', [MyRentalController::class, 'index'])
        ->name('rentals.index');

    // Permintaan sewa pemilik
    Route::prefix('owner')->name('owner.')->group(function () {
        Route::get('/rentals', [OwnerRentalController::class, 'index'])
            ->name('rentals.index');

        Route::patch('/rentals/{rental}/approve', [OwnerRentalController::class, 'approve'])
            ->name('rentals.approve');

        Route::patch('/rentals/{rental}/reject', [OwnerRentalController::class, 'reject'])
            ->name('rentals.reject');
    });

    // Pembayaran
    Route::get('/rentals/{rental}/payment', [PaymentController::class, 'show'])
        ->name('payments.show');

    Route::post('/rentals/{rental}/payment', [PaymentController::class, 'store'])
        ->name('payments.store');

    // Review dan laporan
    Route::post('/rentals/{rental}/review', [ReviewController::class, 'store'])
        ->name('reviews.store');

    Route::post('/barang/{item:slug}/report', [ReportController::class, 'store'])
        ->name('reports.store');

    // Proses serah terima dan pengembalian
    Route::patch('/rentals/{rental}/handover', [RentalProcessController::class, 'handover'])
        ->name('rentals.handover');

    Route::patch('/rentals/{rental}/request-return', [RentalProcessController::class, 'requestReturn'])
        ->name('rentals.requestReturn');

    Route::patch('/rentals/{rental}/confirm-return', [RentalProcessController::class, 'confirmReturn'])
        ->name('rentals.confirmReturn');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{id}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');

    // Admin
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/payments', [AdminPaymentController::class, 'index'])
            ->name('payments.index');

        Route::patch('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])
            ->name('payments.approve');

        Route::patch('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])
            ->name('payments.reject');

        Route::get('/reports', [AdminReportController::class, 'index'])
            ->name('reports.index');

        Route::patch('/reports/{report}', [AdminReportController::class, 'update'])
            ->name('reports.update');
    });
});
