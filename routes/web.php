<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DataMasyarakatController;
use App\Http\Controllers\DataPetugasController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PengaduanSayaController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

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
    return view('landing');
});
// Halaman masyarakat
Route::group(['middleware' => ['auth:masyarakat']], function () {
    Route::get('/masyarakat', function () {
        return view('masyarakat.home');
    });
});

// Halaman admin dan petugas
Route::group(['middleware' => ['auth:petugas']], function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->middleware('checkLevel:admin'); // Hanya admin

    Route::get('/petugas', function () {
        return view('petugas.dashboard');
    })->middleware('checkLevel:petugas'); // Hanya petugas
});
// login, logout dan register
Route::post('/login',[LoginController::class, 'aksi'])->name('aksi');
Route::resource('/register', LoginController::class);
Route::get('/login', [LoginController::class, 'index'])->name('login.index');
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/logout',[LoginController::class,'logout']);

// data master
// Route::resource('/Data_Petugas', DataPetugasController::class);
// Route::resource('/Data_Masyarakat', DataMasyarakatController::class);

// pengaduan
Route::resource('/pengaduan', PengaduanController::class);
Route::get('/PengaduanSaya', [PengaduanController::class, 'pengaduansaya'])->name('PengaduanSaya.pengaduansaya');
Route::delete('/PengaduanSaya/{id_pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduansaya.destroy');
Route::get('/verifikasi', [PengaduanController::class, 'verifikasiIndex'])->name('verifikasi.verifikasi');
Route::post('/verifikasi/{id_pengaduan}/validasi', [PengaduanController::class, 'validasi'])->name('verifikasi.validasi');
Route::get('/validasi', [PengaduanController::class, 'validasiIndex'])->name('validasi.index');
Route::delete('/verifikasi/{id_pengaduan}', [VerifikasiController::class, 'destroy'])->name('verifikasi.destroy');
Route::get('/pengaduan/{id_pengaduan}/edit', [PengaduanController::class, 'edit'])->name('pengaduan.edit');
Route::put('/pengaduan/{id_pengaduan}', [PengaduanController::class, 'update'])->name('pengaduan.update');
Route::get('/PengaduanSelesai', [PengaduanController::class, 'selesaiIndex'])->name('PengaduanSelesai.selesaiIndex');



// tanggapan
Route::post('/tanggapan/{id_pengaduan}', [TanggapanController::class, 'store'])->name('tanggapan.store');

// //laporan
// Route::get('/Laporan', [LaporanController::class, 'index'])->name('Laporan.index');
// Route::get('/Laporan/pdf', [LaporanController::class, 'generatePdf'])->name('Laporan.generate-pdf');

Route::group(['middleware' => ['admin.authenticate']], function () {
    // Data Mater
    Route::resource('/Data_Petugas', DataPetugasController::class);
    Route::resource('/Data_Masyarakat', DataMasyarakatController::class);

    // Laporan
    Route::get('/Laporan', [LaporanController::class, 'index'])->name('Laporan.index');
    Route::get('/Laporan/pdf', [LaporanController::class, 'generatePdf'])->name('Laporan.generate-pdf');
    // Route::get('/print/{id}', [LaporanController::class, 'printById'])->name('print.byId');

    //log activity
    Route::get('/log_activity', [LogActivityController::class, 'index'])->name('log.activity');

    //grafik

    Route::get('/admin/grafik-pengaduan', [AdminController::class, 'grafikPengaduan'])->name('admin.grafik_pengaduan');


});
