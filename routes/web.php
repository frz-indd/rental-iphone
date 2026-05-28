<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Models\Iphone;
use App\Models\Booking;

// Public routes
Route::get('/', [HomeController::class, 'index']);
Route::get('/home', function () {
    return redirect()->route('dashboard');
});
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/iphone/{slug}', [ProductController::class, 'show']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirectToProvider'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback'])->name('social.callback');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// User authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('user.dashboard');
    })->name('dashboard');

    // Booking routes
    Route::get('/iphone/{iphone}/book', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{booking}/confirm', [BookingController::class, 'confirm'])->name('booking.confirm');
    Route::post('/booking/{booking}/confirm-action', [BookingController::class, 'confirmAction'])->name('booking.confirmAction');
    Route::get('/booking/{booking}/payment', [BookingController::class, 'payment'])->name('booking.payment');
    Route::post('/booking/{booking}/payment-confirm', [BookingController::class, 'paymentConfirm'])->name('booking.paymentConfirm');
    Route::post('/booking/{booking}/return-request', [BookingController::class, 'requestReturn'])->name('booking.returnRequest');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::get('/bookings', [BookingController::class, 'index'])->name('booking.index');
});

// Admin routes
Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'admin']);

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $pendingBookings = Booking::with(['user', 'iphone'])
            ->where('status', 'pending')
            ->latest()
            ->take(8)
            ->get();
        $products = Iphone::latest()->paginate(8);

        return view('admin.dashboard', compact('pendingBookings', 'products'));
    })->name('dashboard');
    
    Route::resource('products', AdminProductController::class);
    Route::get('/products/{product}/delete-confirm', [AdminProductController::class, 'deleteConfirm'])->name('products.delete-confirm');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
    Route::post('/bookings/{booking}/return-confirm', [AdminBookingController::class, 'confirmReturn'])->name('bookings.return-confirm');
    Route::post('/bookings/{booking}/return-not-yet', [AdminBookingController::class, 'markNotReturned'])->name('bookings.return-not-yet');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [AdminReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('/reports/excel', [AdminReportController::class, 'excel'])->name('reports.excel');
});
