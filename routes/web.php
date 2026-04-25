<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiemController;
use App\Http\Controllers\SinhVienController;

Route::get('/', [DiemController::class, 'index']);
Route::get('/diem', [DiemController::class, 'index']);

// CRUD điểm
Route::get('/diem/create', [DiemController::class, 'create']);
Route::post('/diem/store', [DiemController::class, 'store']);
Route::get('/diem/edit/{id}', [DiemController::class, 'edit']);
Route::post('/diem/update/{id}', [DiemController::class, 'update']);
Route::get('/diem/delete/{id}', [DiemController::class, 'destroy']);

// CRUD sinh viên
Route::get('/sinhvien', [SinhVienController::class, 'index']);
Route::get('/sinhvien/create', [SinhVienController::class, 'create']);
Route::post('/sinhvien/store', [SinhVienController::class, 'store']);
Route::get('/sinhvien/edit/{id}', [SinhVienController::class, 'edit']);
Route::post('/sinhvien/update/{id}', [SinhVienController::class, 'update']);
Route::get('/sinhvien/delete/{id}', [SinhVienController::class, 'destroy']);