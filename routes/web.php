<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatkulController;
use App\Http\Controllers\JadwalController;

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/profile/edit', [ProfileController::class, 'editMode'])->name('profile.edit');
Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

Route::get('/dosen', [DosenController::class, 'index'])->name('data.dosen');
Route::post('/dosen/delete', [DosenController::class, 'deleteDosen'])->name('dosen.delete');
Route::post('/dosen/store', [DosenController::class, 'storeDosen'])->name('dosen.store');
Route::put('/dosen/update', [DosenController::class, 'updateDosen'])->name('dosen.update');
Route::get('/dosen/fetch-details/{nidn}', [DosenController::class, 'fetchDetails'])->name('dosen.fetch_details');

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');
Route::post('/mahasiswa/store', [MahasiswaController::class, 'storeMahasiswa'])->name('mahasiswa.store');
Route::post('/mahasiswa/delete', [MahasiswaController::class, 'deleteMahasiswa'])->name('mahasiswa.delete');
Route::put('/mahasiswa/update', [MahasiswaController::class, 'updateMahasiswa'])->name('mahasiswa.update');
Route::get('/mahasiswa/fetch-details/{nim}', [MahasiswaController::class, 'fetchDetails'])->name('mahasiswa.fetch_details');

Route::get('/matkul', [MatkulController::class, 'index'])->name('matkul');
Route::post('/matkul/store', [MatkulController::class, 'storeMatkul'])->name('matkul.store');
Route::post('/matkul/delete', [MatkulController::class, 'deleteMatkul'])->name('matkul.delete');
Route::put('/matkul/update', [MatkulController::class, 'updateMatkul'])->name('matkul.update');
Route::get('/matkul/fetch-details/{kode}', [MatkulController::class, 'fetchDetails'])->name('matkul.fetch_details');

Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal');
Route::post('/jadwal/store', [JadwalController::class, 'storeJadwal'])->name('jadwal.store');
Route::post('/jadwal/delete', [JadwalController::class, 'deleteJadwal'])->name('jadwal.delete');
Route::put('/jadwal/update', [JadwalController::class, 'updateJadwal'])->name('jadwal.update');
Route::get('/jadwal/fetch-details/{jadwal_id}', [JadwalController::class, 'fetchDetails'])->name('jadwal.fetch_details');
Route::get('/jadwal/partisipan/{jadwal_id}', [JadwalController::class, 'fetchPartisipan'])->name('jadwal.partisipan');
Route::post('/jadwal/partisipan/add', [JadwalController::class, 'addPartisipan'])->name('jadwal.partisipan.add');
Route::post('/jadwal/partisipan/remove', [JadwalController::class, 'removePartisipan'])->name('jadwal.partisipan.remove');