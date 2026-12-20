<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SportCategoryController as AdminSportCategoryController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\VenueController as AdminVenueController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\CatalogController as CustomerCatalogController;
use App\Http\Controllers\Customer\CheckoutController as CustomerCheckoutController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Vendor\ActiveVenueController as VendorActiveVenueController;
use App\Http\Controllers\Vendor\BookingController as VendorBookingController;
use App\Http\Controllers\Vendor\CourtController as VendorCourtController;
use App\Http\Controllers\Vendor\DashboardController as VendorDashboardController;
use App\Http\Controllers\Vendor\PayoutSettingController;
use App\Http\Controllers\Vendor\ReviewReplyController;
use App\Http\Controllers\Vendor\ScheduleController;
use App\Http\Controllers\Vendor\VenueController as VendorVenueController;
use App\Http\Controllers\Webhook\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CustomerCatalogController::class, 'home'])->name('home');

Route::post('/locale/{locale}', LocaleController::class)
    ->whereIn('locale', ['id', 'en'])
    ->name('locale.switch');

Route::get('/venues/{venue:slug}', [CustomerCatalogController::class, 'show'])->name('venues.show');
Route::get('/venues/{venue:slug}/courts/{court}/slots', [CustomerCatalogController::class, 'slots'])
    ->scopeBindings()
    ->name('venues.courts.slots');

Route::post('/webhooks/payment', PaymentWebhookController::class)->name('webhooks.payment');

Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    $user = $request->user();

    return match (true) {
        $user?->isAdmin() => redirect()->route('admin.dashboard'),
        $user?->isVendor() => redirect()->route('vendor.dashboard'),
        default => redirect()->route('home'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('customer')
    ->as('customer.')
    ->middleware(['auth', 'role:customer'])
    ->group(function () {
        Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings', [CustomerBookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{booking:booking_code}', [CustomerBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking:booking_code}/cancel', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');

        Route::get('/bookings/{booking:booking_code}/checkout', [CustomerCheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/bookings/{booking:booking_code}/pay', [CustomerCheckoutController::class, 'pay'])->name('checkout.pay');
        Route::post('/bookings/{booking:booking_code}/sync-payment', [CustomerCheckoutController::class, 'sync'])->name('checkout.sync');

        Route::post('/bookings/{booking:booking_code}/reviews', [CustomerReviewController::class, 'store'])->name('reviews.store');
        Route::patch('/reviews/{review}', [CustomerReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [CustomerReviewController::class, 'destroy'])->name('reviews.destroy');
    });

Route::prefix('vendor')
    ->as('vendor.')
    ->middleware(['auth', 'role:vendor'])
    ->group(function () {
        Route::get('/dashboard', VendorDashboardController::class)->name('dashboard');
        Route::post('/active-venue', VendorActiveVenueController::class)->name('active-venue.switch');
        Route::resource('venues', VendorVenueController::class);
        Route::resource('venues.courts', VendorCourtController::class)->except(['show'])->scoped();
        Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
        Route::get('/bookings', [VendorBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking:booking_code}', [VendorBookingController::class, 'show'])->name('bookings.show');
        Route::get('/reviews', [ReviewReplyController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/reply', [ReviewReplyController::class, 'update'])->name('reviews.reply');
        Route::get('/payout-settings', [PayoutSettingController::class, 'edit'])->name('payout-settings.edit');
        Route::patch('/payout-settings', [PayoutSettingController::class, 'update'])->name('payout-settings.update');
    });

Route::prefix('admin')
    ->as('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::resource('sport-categories', AdminSportCategoryController::class)->except(['show']);

        Route::get('/venues', [AdminVenueController::class, 'index'])->name('venues.index');
        Route::get('/venues/{venue}', [AdminVenueController::class, 'show'])->name('venues.show');
        Route::patch('/venues/{venue}', [AdminVenueController::class, 'update'])->name('venues.update');
        Route::delete('/venues/{venue}', [AdminVenueController::class, 'destroy'])->name('venues.destroy');

        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{booking:booking_code}', [AdminTransactionController::class, 'show'])->name('transactions.show');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    });

require __DIR__.'/auth.php';
