<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MeetingRoomController;

Route::get('/', [MeetingRoomController::class, 'index'])->name('ruang-meeting');
Route::get('/ruang-meeting/create', [MeetingRoomController::class, 'create'])->name('ruang-meeting.create');
Route::post('/ruang-meeting', [MeetingRoomController::class, 'store'])->name('ruang-meeting.store');
Route::get('/pengajuan-perangkat', [MeetingRoomController::class, 'pengajuan_perangkat'])->name('pengajuan-perangkat');
Route::post('/pengajuan-perangkat', [MeetingRoomController::class, 'pengajuan_perangkat'])->name('pengajuan-perangkat');


// AJAX endpoint untuk ambil kapasitas ruangan
Route::get('/get-room-capacity/{id}', [MeetingRoomController::class, 'getRoomCapacity'])->name('get-room-capacity');
