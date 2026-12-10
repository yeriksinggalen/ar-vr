<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Public Tourism Portal Routes
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/sitemap.xml', [PortalController::class, 'sitemap'])->name('portal.sitemap');
Route::get('/destinasi/{destination:slug}', [PortalController::class, 'show'])->name('portal.show');
Route::get('/vr/{destination:slug}', [PortalController::class, 'vr'])->name('portal.vr');
Route::get('/ar/{destination:slug}', [PortalController::class, 'ar'])->name('portal.ar');
Route::get('/brosur/{destination:slug}', [PortalController::class, 'brochure'])->name('portal.brochure');
Route::post('/booking/{destination:slug}', [PortalController::class, 'storeBooking'])->name('portal.booking');
Route::get('/pembayaran/{bookingCode}', [PortalController::class, 'payment'])->name('portal.payment');
Route::post('/pembayaran/{bookingCode}/konfirmasi', [PortalController::class, 'confirmPayment'])->name('portal.payment.confirm');
Route::post('/ulasan/{destination:slug}', [PortalController::class, 'storeReview'])->name('portal.review');
Route::get('/tiket/{bookingCode}', [PortalController::class, 'ticket'])->name('portal.ticket');
Route::get('/lang/{lang}', [PortalController::class, 'switchLang'])->name('portal.lang');
Route::post('/chatbot/ask', [\App\Http\Controllers\ChatbotController::class, 'ask'])
    ->middleware('throttle:30,1')
    ->name('portal.chatbot');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Visitor Routes
Route::middleware('auth')->group(function () {
    Route::get('/tiket-saya', [AuthController::class, 'myTickets'])->name('portal.my_tickets');
});

// Analytics (Super Admin & Destination Manager)
Route::middleware(['auth', 'role:super_admin,destination_manager'])->group(function () {
    Route::get('/analitik', [PortalController::class, 'analytics'])->name('portal.analytics');
});

// RBAC Protected Admin Workspace
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:super_admin,destination_manager,ticket_officer'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::middleware('role:super_admin')->group(function () {
        Route::post('/destinasi', [AdminController::class, 'store'])->name('store');
        Route::delete('/destinasi/{destination:slug}', [AdminController::class, 'destroy'])->name('destroy');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('user.role');
    });

    Route::middleware('role:super_admin,destination_manager')->group(function () {
        Route::get('/destinasi/{destination:slug}/edit', [AdminController::class, 'edit'])->name('edit');
        Route::put('/destinasi/{destination:slug}', [AdminController::class, 'update'])->name('update');
        Route::post('/destinasi/{destination:slug}/hotspot', [AdminController::class, 'storeHotspot'])->name('hotspot.store');
        Route::delete('/hotspot/{hotspot}', [AdminController::class, 'destroyHotspot'])->name('hotspot.destroy');
    });

    Route::middleware('role:super_admin,ticket_officer')->group(function () {
        Route::patch('/booking/{booking}', [AdminController::class, 'updateBookingStatus'])->name('booking.status');
        Route::post('/booking/verify-qr', [AdminController::class, 'verifyQrBooking'])->name('booking.verify');
    });
});
