<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ChristmasDemoController;

Route::get('/', function () {
    return view('redirect-admin');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/pdf/quotations/{quotation}', [PdfController::class, 'quotation'])
        ->name('pdf.quotation');

    Route::get('/pdf/invoices/{invoice}', [PdfController::class, 'invoice'])
        ->name('pdf.invoice');

    Route::get('/pdf/payments/{payment}', [PdfController::class, 'payment'])
        ->name('pdf.payment');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/payroll/{payroll}/payslip', [PayslipController::class, 'show'])
        ->name('payroll.payslip');
});

// Public, unguessable demo link sent to customers (no login needed).
Route::get('/christmas/{token}', [ChristmasDemoController::class, 'show'])->name('christmas.demo');
Route::post('/christmas/{token}/respond', [ChristmasDemoController::class, 'respond'])->name('christmas.respond')->middleware('throttle:20,1');

// Dummy preview of the customer page (nothing is saved). Pick a level: /christmas-sample/sparkle|festive|magic
Route::get('/christmas-sample/{package?}', [ChristmasDemoController::class, 'sample'])->name('christmas.sample');
