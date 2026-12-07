<?php

use App\Http\Controllers\Admin\CaregiverController;
use App\Http\Controllers\Admin\CareSessionController;
use App\Http\Controllers\Admin\ChildController as AdminChildController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Caregiver\ChildController as CaregiverChildController;
use App\Http\Controllers\Parent\SessionController as ParentSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [AdminChildController::class, 'index'])->name('children.index');
        Route::get('/children/create', [AdminChildController::class, 'create'])->name('children.create');
        Route::post('/children', [AdminChildController::class, 'store'])->name('children.store');
        Route::get('/children/{child}', [AdminChildController::class, 'show'])->name('children.show');
        Route::get('/children/{child}/edit', [AdminChildController::class, 'edit'])->name('children.edit');
        Route::put('/children/{child}', [AdminChildController::class, 'update'])->name('children.update');
        Route::patch('/children/{child}/toggle-active', [AdminChildController::class, 'toggleActive'])->name('children.toggle-active');
        Route::delete('/children/{child}', [AdminChildController::class, 'destroy'])->name('children.destroy');
        Route::get('/children/{child}/logs', [AdminChildController::class, 'logs'])->name('children.logs');
        Route::get('/children/{child}/invoices', [AdminChildController::class, 'invoices'])->name('children.invoices');
        Route::get('/children/{child}/notes', [AdminChildController::class, 'notes'])->name('children.notes');
        Route::post('/children/{child}/notes', [AdminChildController::class, 'storeNote'])->name('children.notes.store');
        Route::post('/children/{child}/check-in', [CareSessionController::class, 'checkIn'])->name('children.check-in');

        Route::get('/sessions/{session}/link', [CareSessionController::class, 'showLink'])->name('sessions.link');
        Route::post('/sessions/{session}/regenerate-code', [CareSessionController::class, 'regenerateCode'])->name('sessions.regenerate-code');
        Route::get('/sessions/{session}/pickup', [CareSessionController::class, 'showPickup'])->name('sessions.pickup');
        Route::post('/sessions/{session}/pickup', [CareSessionController::class, 'verifyPickup'])
            ->middleware('throttle:15,1')
            ->name('sessions.pickup.verify');

        Route::get('/caregivers', [CaregiverController::class, 'index'])->name('caregivers.index');
        Route::get('/caregivers/create', [CaregiverController::class, 'create'])->name('caregivers.create');
        Route::post('/caregivers', [CaregiverController::class, 'store'])->name('caregivers.store');
        Route::get('/caregivers/{caregiver}/edit', [CaregiverController::class, 'edit'])->name('caregivers.edit');
        Route::put('/caregivers/{caregiver}', [CaregiverController::class, 'update'])->name('caregivers.update');
        Route::patch('/caregivers/{caregiver}/toggle-active', [CaregiverController::class, 'toggleActive'])->name('caregivers.toggle-active');
        Route::delete('/caregivers/{caregiver}', [CaregiverController::class, 'destroy'])->name('caregivers.destroy');
        Route::put('/caregivers/{caregiver}/assign', [CaregiverController::class, 'assignChildren'])->name('caregivers.assign');

        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::post('/invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

Route::middleware(['auth', 'role:caregiver'])
    ->prefix('caregiver')
    ->name('caregiver.')
    ->group(function (): void {
        Route::get('/', [CaregiverChildController::class, 'index'])->name('children.index');
        Route::get('/children/{child}', [CaregiverChildController::class, 'show'])->name('children.show');
        Route::post('/children/{child}/logs', [CaregiverChildController::class, 'storeLog'])->name('children.logs.store');
        Route::post('/children/{child}/notes', [CaregiverChildController::class, 'storeNote'])->name('children.notes.store');
    });

Route::middleware(['session.link'])
    ->prefix('s/{token}')
    ->name('parent.session.')
    ->group(function (): void {
        Route::get('/', [ParentSessionController::class, 'show'])->name('show');
        Route::post('/notes', [ParentSessionController::class, 'storeNote'])
            ->middleware('throttle:20,1')
            ->name('notes.store');
    });
