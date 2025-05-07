<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ConcertController;

// ✅ หน้าแรกเปลี่ยนเป็น redirect ไปยังหน้าจองตั๋ว
Route::get('/', function () {
    return redirect('/tickets/create');
});

// ตั๋ว
Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/tickets/create', [TicketController::class, 'create']);
Route::post('/tickets', [TicketController::class, 'store']);

// จองตั๋วคอนเสิร์ต
Route::get('/concerts/{id}', [TicketController::class, 'show'])->name('concerts.show');
Route::post('/concerts/{id}/book', [TicketController::class, 'book'])->name('concerts.book');

// เช็คอิน QR
Route::get('/checkin/{id}', [TicketController::class, 'checkin'])->name('concerts.checkin');
