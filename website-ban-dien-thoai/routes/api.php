<?php

use App\Http\Controllers\DiaChiController;
use Illuminate\Support\Facades\Route;

Route::get('/phuong-xa', [DiaChiController::class, 'getPhuongXa']); // dạng ?tinh_id=...
Route::get('/tinh-thanh', [DiaChiController::class, 'getTinhThanh']);
Route::get('/tinh-thanh/{id}/phuong-xa', [DiaChiController::class, 'getPhuongXaTheoTinh']);
