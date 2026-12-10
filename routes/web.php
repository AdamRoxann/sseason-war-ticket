<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LoadTestController;
use App\Http\Controllers\OcrController;
use App\Http\Controllers\TicketWarController;
use App\Http\Controllers\BazaarSignupController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BazaarCodeController;
use App\Http\Controllers\Admin\BazaarVerificatorController;
use App\Http\Controllers\Admin\WristbandController;
use App\Http\Controllers\Admin\GateController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketWarController::class, 'home'])->name('home');

Route::post('/ocr/ktp', [OcrController::class, 'extractNik'])->middleware('throttle:10,1')->name('ocr.ktp');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1');
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/ticket-war', [TicketWarController::class, 'show'])->name('ticket-war');
    Route::get('/ticket-war/availability', [TicketWarController::class, 'availability'])->name('ticket-war.availability');
    Route::post('/waiting-room/enter', [TicketWarController::class, 'enter'])->name('waiting-room.enter');
    Route::post('/waiting-room/enter-manual', [TicketWarController::class, 'enterManual'])->name('waiting-room.enter-manual');
    Route::get('/waiting-room/{entry}', [TicketWarController::class, 'waitingRoom'])->name('waiting-room.show');
    Route::get('/waiting-room/{entry}/checkout', [TicketWarController::class, 'checkoutForm'])->name('waiting-room.checkout-form');
    Route::post('/waiting-room/{entry}/checkout', [TicketWarController::class, 'checkout'])->middleware('throttle:5,1')->name('waiting-room.checkout');
    Route::get('/my-tickets', [TicketWarController::class, 'myTickets'])->name('tickets.index');
    Route::get('/my-tickets/{ticket}', [TicketWarController::class, 'ticket'])->name('tickets.show');
    Route::post('/ktp/reupload', [TicketWarController::class, 'reuploadKtp'])->middleware('throttle:5,10')->name('ktp.reupload');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
});

// Load test pre-auth endpoint — staging/local only, guarded by X-LoadTest-Secret header
if (app()->environment(['local', 'staging'])) {
    Route::get('/loadtest/session/{userId}', [LoadTestController::class, 'session'])
        ->middleware('throttle:10000,1')
        ->name('loadtest.session');
}

Route::get('/bazaar-signup/{code}', [BazaarSignupController::class, 'show'])->name('bazaar-signup.show');
Route::post('/bazaar-signup/{code}', [BazaarSignupController::class, 'register'])->name('bazaar-signup.register')->middleware('throttle:5,1');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::post('/users/{user}/ktp-status', [AdminController::class, 'updateKtpStatus'])->name('users.ktp-status');
    Route::get('/users/{user}/ktp-status', [AdminController::class, 'getKtpStatus'])->name('users.ktp-status.get');
    Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
    Route::get('/events', [AdminController::class, 'events'])->name('events');
    Route::get('/events/create', [AdminController::class, 'createEvent'])->name('events.create');
    Route::post('/events', [AdminController::class, 'storeEvent'])->name('events.store');
    Route::get('/events/{event}/edit', [AdminController::class, 'editEvent'])->name('events.edit');
    Route::put('/events/{event}', [AdminController::class, 'updateEvent'])->name('events.update');
    Route::delete('/events/{event}', [AdminController::class, 'destroyEvent'])->name('events.destroy');
    Route::post('/events/{event}/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/events/{event}/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/events/{event}/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
    Route::post('/tickets/{ticket}/validate', [AdminController::class, 'validateTicket'])->name('tickets.validate');
    Route::post('/tickets/{ticket}/reject', [AdminController::class, 'rejectTicket'])->name('tickets.reject');
    Route::post('/tickets/{ticket}/decline-reupload', [AdminController::class, 'declineReupload'])->name('tickets.decline-reupload');
    Route::post('/tickets/{ticket}/hold', [AdminController::class, 'holdTicket'])->name('tickets.hold');
    Route::get('/tickets/{ticket}/status', [AdminController::class, 'ticketStatus'])->name('tickets.status');
    Route::delete('/tickets/{ticket}/unlink', [AdminController::class, 'unlinkTicket'])->name('tickets.unlink');
    Route::get('/scan', [TicketWarController::class, 'scanPage'])->name('scan');
    Route::post('/scan/check-in', [TicketWarController::class, 'checkIn'])->middleware('throttle:120,1')->name('scan.check-in');
    Route::post('/scan/manual-register', [AdminController::class, 'manualRegisterAttendee'])->name('scan.manual-register');
    Route::get('/users/search', [AdminController::class, 'searchUsers'])->name('users.search');
    Route::get('/bazaar-codes', [BazaarCodeController::class, 'index'])->name('bazaar-codes.index');
    Route::post('/bazaar-codes', [BazaarCodeController::class, 'store'])->name('bazaar-codes.store');
    Route::post('/bazaar-codes/{bazaarCode}/link', [BazaarCodeController::class, 'linkUser'])->name('bazaar-codes.link');
    Route::post('/bazaar-codes/{bazaarCode}/unlink', [BazaarCodeController::class, 'unlinkUser'])->name('bazaar-codes.unlink');
    Route::delete('/bazaar-codes/{bazaarCode}', [BazaarCodeController::class, 'destroy'])->name('bazaar-codes.destroy');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/ktp-gate', [AdminController::class, 'toggleKtpGate'])->name('settings.ktp-gate');
    Route::post('/settings/ktp-reupload', [AdminController::class, 'toggleKtpReupload'])->name('settings.ktp-reupload');
    Route::post('/settings/blast-ktp-open', [AdminController::class, 'blastKtpGateOpen'])->name('settings.blast-ktp-open');
    Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('activity-logs');
    Route::get('/queue-stats', [AdminController::class, 'queueStats'])->name('queue-stats');
    Route::get('/bazaar/verificator', [BazaarVerificatorController::class, 'index'])->name('bazaar.verificator');
    Route::post('/bazaar/verificator/check-nik', [BazaarVerificatorController::class, 'checkNik'])->name('bazaar.verificator.check-nik');
    Route::post('/bazaar/verificator/issue', [BazaarVerificatorController::class, 'issueToExisting'])->name('bazaar.verificator.issue');
    Route::post('/bazaar/verificator/generate-signup', [BazaarVerificatorController::class, 'generateSignup'])->name('bazaar.verificator.generate-signup');
    Route::get('/bazaar/wristband', [WristbandController::class, 'index'])->name('bazaar.wristband');
    Route::post('/bazaar/wristband/link', [WristbandController::class, 'link'])->name('bazaar.wristband.link');
    Route::get('/bazaar/wristband/lookup', [WristbandController::class, 'lookup'])->name('bazaar.wristband.lookup');
    Route::post('/tickets/{ticket}/unlink-wristband', [WristbandController::class, 'unlinkFromTicket'])->name('tickets.unlink-wristband');
    Route::get('/gate', [GateController::class, 'index'])->name('gate');
    Route::post('/gate/scan', [GateController::class, 'scan'])->name('gate.scan');
    Route::get('/gate/search', [GateController::class, 'search'])->name('gate.search');
    Route::post('/gate/manual-checkin', [GateController::class, 'manualCheckIn'])->name('gate.manual-checkin');
    Route::get('/gate/check-wristband', [GateController::class, 'checkWristband'])->name('gate.check-wristband');
    Route::get('/gate/checkin-count', [GateController::class, 'checkinCount'])->name('gate.checkin-count');
    Route::post('/gate/walkin-checkin', [GateController::class, 'walkinCheckIn'])->name('gate.walkin-checkin');
});
