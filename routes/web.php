<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\QrPrintController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/menu/{qrToken}', [MenuController::class, 'show'])->name('menu.show');
Route::post('/menu/{qrToken}/order', [MenuController::class, 'order'])->name('menu.order');

Route::get('/orders/{order}/print', [MenuController::class, 'printOrder'])->name('orders.print')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/qr/{table}/preview', [QrPrintController::class, 'preview'])->name('qr.preview');
    Route::get('/qr/{table}/pdf', [QrPrintController::class, 'pdf'])->name('qr.pdf');
    Route::get('/qr/{table}/png', [QrPrintController::class, 'downloadPng'])->name('qr.download-png');
});
