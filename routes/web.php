<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('app');
// });

Route::get('/toko', function () {
    return view('toko');
});

Route::get('admin/dashboard', [AdminController::class, 'dashboard'])->middleware('auth')->name('dashboard');
Route::post('admin/update-status', [AdminController::class, 'status'])->middleware('auth')->name('status');
Route::post('admin/delete-trans', [AdminController::class, 'deletetrans'])->middleware('auth')->name('delete-trans');
Route::get('admin/game', [AdminController::class, 'game'])->middleware('auth')->name('game');
Route::post('admin/tambah-game', [AdminController::class, 'tambahgame'])->middleware('auth')->name('tambah-game');
Route::post('admin/delete-game', [AdminController::class, 'deletegame'])->middleware('auth')->name('delete-game');
Route::get('admin/product',[AdminController::class, 'product'])->middleware('auth')->name('product');
Route::post('admin/tambah-product', [AdminController::class, 'tambahproduct'])->middleware('auth')->name('tambah-product');
Route::post('admin/delete-product', [AdminController::class, 'deleteproduct'])->middleware('auth')->name('delete-product');

Route::get('/', [LoginController::class, 'app'])->name('app');
Route::get('/show-regis', [LoginController::class, 'showregis'])->name('show-regis');
Route::post('/regis', [LoginController::class, 'register'])->name('regis');
Route::get('/lgin', [LoginController::class, 'login'])->name('lgin');
Route::post('/proses', [LoginController::class, 'proses'])->name('proses');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/transaction', [TransactionController::class, 'transaksi']);
Route::post('/payment', [PaymentController::class, 'charge']);
Route::get('/{game}', [PaymentController::class, 'index'])->name('game-product');
Route::post('/checkout', [ PaymentController::class, 'checkout']);