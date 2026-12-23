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
Route::post('/christmas/{token}/order', [ChristmasDemoController::class, 'order'])->name('christmas.order')->middleware('throttle:10,1');
Route::post('/payhere/notify', [ChristmasDemoController::class, 'payhereNotify'])->name('payhere.notify');
Route::post('/christmas/{token}/respond', [ChristmasDemoController::class, 'respond'])->name('christmas.respond')->middleware('throttle:20,1');

// Dummy preview of the customer page (nothing is saved). Pick a level: /christmas-sample/sparkle|festive|magic
Route::get('/christmas-sample/{package?}', [ChristmasDemoController::class, 'sample'])->name('christmas.sample');

// Client support: the "Help / Report an issue" link on a client's site opens /support/{project token}.
Route::prefix('support')->group(function () {
    Route::get('/ticket/{token}', [\App\Http\Controllers\SupportController::class, 'ticket'])->name('support.ticket');
    Route::post('/ticket/{token}/reply', [\App\Http\Controllers\SupportController::class, 'reply'])->name('support.reply')->middleware('throttle:10,1');
    Route::get('/{projectToken}', [\App\Http\Controllers\SupportController::class, 'form'])->name('support.form');
    Route::post('/{projectToken}', [\App\Http\Controllers\SupportController::class, 'store'])->name('support.store')->middleware('throttle:5,1');
});
