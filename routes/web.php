<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/pcr', function () {
    return 'Selamat datang di kampus PCR!!';
});

Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: ' . $param1;
});

Route::get('/mahasiswa', function () {
    return 'Halo Mahasiswa';
})->name('mahasiswa.show');

Route::get('/about', function () {
    return view('halaman-about');
});

Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);

Route::get('/home', [HomeController::class, 'index']);

Route::get('/pegawai', [PegawaiController::class, 'index']);

Route::post('/signup', [HomeController::class, 'signup'])->name('home.signup');

Route::get('/auth', [AuthController::class, 'index'])->name(name: 'auth');
Route::post('/auth/login', [AuthController::class, 'login'])->name(name: 'auth.login');


// Login Routes — hanya tampil kalau buka /login
Route::get('/login', [AuthController::class, 'index'])->name('login.form');     // tampil form login
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');  // proses login


// Register Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/auth/register', [AuthController::class, 'register'])->name('register.submit');

// Admin Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

//router asset admin
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

//route pelanggan
Route::get('pelanggan', [PelangganController::class, 'index'])->name('pelanggan.list');

//route tambah data dan simpan data pelanggan
Route::get('pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');
