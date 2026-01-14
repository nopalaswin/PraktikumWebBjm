<?php

<<<<<<< HEAD
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController; 


Route::get('/', function () {
    return view('login');
});

//ini route login
Route::post('/login', [LoginController::class, 'login']);

//ini route admin
Route::get('/admin', [AdminController::class, 'admin']);

//routing crud Barang
Route::get('/admin/barang', [AdminController::class, 'barang']); //ini untuk menampilkan data
Route::get('/admin/barang/tambah', [AdminController::class, 'tambah_barang']); //ini untuk menampilkan form tambah
Route::get('/admin/barang/edit/{id}', [AdminController::class, 'edit_barang']); //ini untuk menampilkan form edit
Route::get('/admin/barang/delete/{id}', [AdminController::class, 'delete_barang']); //ini untuk menghapus data
Route::post('/admin/barang/simpan', [AdminController::class, 'simpan_barang']); //ini untuk menyimpan data
Route::post('/admin/barang/update/{id}', [AdminController::class, 'update_barang']); //ini untuk mengupdate data

Route::get('/admin/laporan', [LaporanController::class, 'index']);
Route::get('/admin/laporan/barang', [LaporanController::class, 'cetak_barang']);

Route::get('/admin/barang-keluar', [BarangKeluarController::class, 'index']);
Route::get('/admin/barang-keluar/tambah', [BarangKeluarController::class, 'tambah']);
Route::post('/admin/barang-keluar/simpan', [BarangKeluarController::class, 'simpan']);

Route::get('/admin/barang-masuk', [BarangMasukController::class, 'index']);
Route::get('/admin/barang-masuk/tambah', [BarangMasukController::class, 'tambah']);
Route::post('/admin/barang-masuk/simpan', [BarangMasukController::class, 'simpan']);
=======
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
    return view('welcome');
});
>>>>>>> 2db182096f6ebf249b856a732d346e25bcf18866
