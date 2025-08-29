<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleRedirectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MuridController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home.welcome');
})->name('welcome');

Route::get('/home/ekstrakulikuler', function () {
    return view('home.ekstrakulikuler');
})->name('ekstrakulikuler');

Route::get('/home/artikel', function () {
    return view('home.artikel');
})->name('artikel');

Route::get('/artikel/kurikulum-merdeka', function () {
    return view('artikel.detail'); 
})->name('detail');

Route::get('/artikel/serunya-p5', function () {
    return view('artikel.p5detail');
})->name('p5detail');

Route::get('/artikel/kegiatan-literasi', function () {
    return view('artikel.literasidetail');
})->name('literasi');

Route::get('/artikel/shalat-dhuha-dan-mabit', function () {
    return view('artikel.shalatdetail');
})->name('shalat');

Route::get('/artikel/school-camp', function () {
    return view('artikel.campdetail');
})->name('camp');

Route::get('/home/kontak', function () {
    return view('home.kontak');
})->name('kontak');

Route::get('/home/pengumuman', function () {
    return view('home.pengumuman');
})->name('pengumuman');

Route::get('/home/ppdb', function () {
    return view('home.ppdb');
})->name('ppdb');

Route::get('/ppdb/daftar', function () {
    return view('ppdb.daftar');
});
Route::post('/ppdb/daftar/store', [App\Http\Controllers\PpdbController::class, 'store']);

Route::get('/search', [SearchController::class, 'search'])->name('search');

Route::get('/home/guru', [GuruController::class, 'index'])->name('guru');

Route::get('home', function () {
    return view('admin.dashboard.home');
})->middleware(['auth', 'verified'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/redirect', [RoleRedirectController::class, 'index'])->name('redirect');

    Route::get('/admin/dashboard/home', fn() => view('admin.dashboard.home'))
        ->middleware('role:admin')->name('dashboard.admin');

    Route::get('guru/dashboard/home', fn() => view('guru.dashboard.home'))
        ->middleware('role:guru')->name('dashboard.guru');

    Route::get('/murid/dashboard/home', fn() => view('/murid.dashboard.home'))
        ->middleware('role:murid')->name('dashboard.murid');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/admin/ppdb', [PpdbController::class, 'index'])->name('admin.ppdb.index');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('kelas', KelasController::class);
});
Route::middleware(['auth', 'role:guru'])->group(function () {
    // routes/web.php
Route::get('/guru', [App\Http\Controllers\GuruController::class, 'index'])->name('guru.index');


Route::get('/guru/dashboard', [GuruController::class, 'dashboard'])->name('guru.dashboard.home');

// Profile Guru
Route::get('/guru/profile', [GuruController::class, 'profile'])->name('guru.profile');

// Update Profile Guru (pakai PUT)
Route::put('/guru/profile/update/{id}', [GuruController::class, 'updateProfile'])->name('guru.profile.update');

// Update Foto User
Route::put('/users/{id}/update-photo', [UserController::class, 'updatePhoto'])->name('users.updatePhoto');
});



Route::middleware(['auth', 'role:murid'])->group(function () {
    // Dashboard Murid
    Route::get('/murid', [MuridController::class, 'dashboard'])->name('murid.dashboard');
    Route::get('/murid/dashboard', [MuridController::class, 'dashboard']);

    // Profile Murid
    Route::get('/murid/profile', [MuridController::class, 'profile'])->name('murid.profile');
    Route::put('/murid/profile/{id}', [MuridController::class, 'updateProfile'])->name('murid.profile.update');

    // Update Foto Murid (opsional kalau mau dipisah dari updateProfile)
    Route::put('/murid/profile/{id}/photo', [UserController::class, 'updatePhoto'])->name('murid.profile.updatePhoto');
});

require __DIR__.'/auth.php';

