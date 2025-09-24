<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\admin\DatabansosController;
use App\Http\Controllers\admin\KategoriBansosController;
use App\Http\Controllers\admin\LevelController;
use App\Http\Controllers\admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\admin\PenggunaController;
use App\Http\Controllers\admin\SyaratController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\LoginUserController;
use App\Http\Controllers\user\DashboardController as UserDashboardController;
use App\Http\Controllers\user\DataBansosController as UserDataBansosController;
use App\Http\Controllers\user\PengajuanController;
use App\Http\Middleware\CekLogin;
use App\Http\Middleware\CekLoginAdmin;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [LoginUserController::class, 'index'])->name('loginuser');
Route::get('/registeruser', [LoginUserController::class, 'register'])->name('registeruser');
Route::post('/registeruser', [LoginUserController::class, 'create'])->name('create.register');
Route::post('/auth', [LoginUserController::class, 'auth'])->name('auth.login');
Route::get('/user/keluar', [LoginUserController::class, 'keluar'])->name('auth.keluar');
Route::get('/user/databansos', [UserDataBansosController::class, 'index'])->name('user.databansos');


Route::middleware([CekLogin::class])->group(function () {
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/user/pengajuan', [PengajuanController::class, 'index'])->name('user.pengajuan');
    Route::post('/user/pengajuan', [PengajuanController::class, 'create'])->name('create.pengajuan');
    Route::get('/user/pengajuan/2', [PengajuanController::class, 'pengajuan2'])->name('user.pengajuan2');
    Route::post('/user/pengajuan/2', [PengajuanController::class, 'create2'])->name('create.pengajuan2');

    Route::get('/user/pengajuan/3', [PengajuanController::class, 'pengajuan3'])->name('user.pengajuan3');
    Route::post('/user/pengajuan/3', [PengajuanController::class, 'create3'])->name('create.pengajuan3');

    Route::put('/user/updatepengajuan/{id}', [PengajuanController::class, 'update1'])->name('update.pengajuan');
    Route::put('/user/updatepengajuan2/{id}', [PengajuanController::class, 'update2'])->name('update.pengajuan2');
    Route::put('/user/updatepengajuan3/{id}', [PengajuanController::class, 'update3'])->name('update.pengajuan3');
    Route::get('/user/status', [PengajuanController::class, 'status'])->name('user.status');
    Route::post('/rekening', [PengajuanController::class, 'rekening'])->name('create.rekening');
});



Route::get('/loginadmin', [LoginAdminController::class, 'index'])->name('loginadmin');
Route::get('/keluar', [LoginAdminController::class, 'keluar'])->name('keluaradmin');
Route::post('/loginadmin', [LoginAdminController::class, 'auth'])->name('auth.loginadmin');

Route::middleware([CekLoginAdmin::class])->group(
    function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/level', [LevelController::class, 'index'])->name('level');
        Route::post('/level', [LevelController::class, 'create'])->name('create.level');
        Route::get('/editlevel/{id}', [LevelController::class, 'editlevel'])->name('editlevel');
        Route::put('/editlevel/{id}', [LevelController::class, 'update'])->name('update.level');
        Route::get('/hapuslevel/{id}', [LevelController::class, 'hapus'])->name('delete.level');

        Route::get('/admin', [AdminController::class, 'index'])->name('admin');
        Route::post('/admin', [AdminController::class, 'create'])->name('create.admin');
        Route::get('/editadmin/{id}', [AdminController::class, 'editadmin'])->name('editadmin');
        Route::put('/editadmin/{id}', [AdminController::class, 'update'])->name('update.admin');
        Route::get('/hapusadmin/{id}', [AdminController::class, 'hapus'])->name('delete.admin');

        Route::get('/syarat', [SyaratController::class, 'index'])->name('syarat');
        Route::post('/syarat', [SyaratController::class, 'create'])->name('create.syarat');
        Route::get('/editsyarat/{id}', [SyaratController::class, 'edit'])->name('editsyarat');
        Route::put('/editsyarat/{id}', [SyaratController::class, 'update'])->name('update.syarat');
        Route::get('/hapussyarat/{id}', [SyaratController::class, 'hapus'])->name('delete.syarat');

        Route::get('/kategori', [KategoriBansosController::class, 'index'])->name('kategori');
        Route::post('/kategori', [KategoriBansosController::class, 'create'])->name('create.kategori');
        Route::get('/editkategori/{id}', [KategoriBansosController::class, 'edit'])->name('editkategori');
        Route::put('/editkategori/{id}', [KategoriBansosController::class, 'update'])->name('update.kategori');
        Route::get('/hapuskategori/{id}', [KategoriBansosController::class, 'hapus'])->name('delete.kategori');

        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
        Route::post('/pengguna', [PenggunaController::class, 'create'])->name('create.pengguna');
        Route::get('/editpengguna/{id}', [PenggunaController::class, 'edit'])->name('editpengguna');
        Route::put('/editpengguna/{id}', [PenggunaController::class, 'update'])->name('update.pengguna');
        Route::get('/hapuspengguna/{id}', [PenggunaController::class, 'hapus'])->name('delete.pengguna');

        Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('admin.pengajuan');
        Route::get('/detailpengajuan/{id}', [AdminPengajuanController::class, 'detail'])->name('admin.detailpengajuan');
        Route::post('/detailpengajuan/{id}', [AdminPengajuanController::class, 'setujui'])->name('admin.detailpengajuan');
        Route::get('/hapuspengajuan/{id}', [AdminPengajuanController::class, 'hapus'])->name('admin.hapuspengajuan');

        Route::get('/bansos', [DatabansosController::class, 'index'])->name('bansos');
    }
);
