<?php

use App\Http\Controllers\CreditApplicationController;
use App\Http\Controllers\DraftCreditApplicationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Internal\CreditApplicationConsoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/solicitudes/crear', [CreditApplicationController::class, 'create'])->name('applications.create');
Route::post('/solicitudes', [CreditApplicationController::class, 'submit'])->name('applications.submit');
Route::post('/solicitudes/borrador', [DraftCreditApplicationController::class, 'store'])->name('applications.draft.store');
Route::post('/solicitudes/borrador/continuar', [DraftCreditApplicationController::class, 'continue'])->name('applications.draft.continue');
Route::get('/mis-solicitudes', [CreditApplicationController::class, 'mine'])->name('applications.mine');
Route::post('/mis-solicitudes', [CreditApplicationController::class, 'lookup'])->name('applications.lookup');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'internal.role'])->group(function (): void {
    Route::get('/consola/solicitudes', [CreditApplicationConsoleController::class, 'index'])->name('internal.applications.index');
    Route::get('/solicitud/{creditApplication}', [CreditApplicationConsoleController::class, 'show'])->name('internal.applications.show');
    Route::post('/solicitud/{creditApplication}/aprobar', [CreditApplicationConsoleController::class, 'approve'])->name('internal.applications.approve');
    Route::post('/solicitud/{creditApplication}/rechazar', [CreditApplicationConsoleController::class, 'reject'])->name('internal.applications.reject');
    Route::post('/solicitud/{creditApplication}/pedir-informacion', [CreditApplicationConsoleController::class, 'requestInformation'])->name('internal.applications.request-information');
});
