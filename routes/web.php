<?php
// cd C:\xampp\htdocs\Sikopam
// http://127.0.0.1:8000
// suruh dia nonton yt ci online-shop
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Generator as Fake;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\BayarController;
use App\Http\Middleware\Authenticate;
use App\Models\User;
use App\Models\Pengguna;

Route::get('/', function () {
    return view('user.beranda');
});

Route::controller(AuthController::class)->prefix('auth')->name('auth.')->group(function(){
	Route::get('/login', 'loginPage')->name('loginPage');
	Route::get('/register', 'registerPage')->name('registerPage');
	Route::post('/store', 'store')->name('store');
	Route::post('/login', 'login')->name('login');
	Route::get('/logout', 'logout')->name('logout');
});

Route::controller(UserController::class)->middleware(['authenticate:user'])->group(function() {
	Route::get('/users', 'getUsers')->name('users');
	Route::get('/users/create', 'create')->name('users.create');
	Route::get('/users/{id}', 'detailUser')->name('users.detail');
	Route::post('/users', 'store')->name('users.store');
	Route::get('/simpan', 'simpanPage')->name('simpanPage');
	Route::post('/users', 'simpanan')->name('simpanan');
	Route::get('/userProfil', 'userProfil')->name('userProfil');
	Route::get('/{id}/edit', 'edit')->name('users.edit');
	Route::put('/{id}/update', 'update')->name('userUpdate');
	Route::delete('/{id}', 'destroy')->name('users.destroy');
});

Route::controller(AdminController::class)->middleware(['authenticate:admin'])->group(function() {
	Route::get('/admin', 'getUsers')->name('admin');
	Route::get('adminSimpan', 'adminSimpan')->name('adminSimpan');
	Route::get('adminPinjam', 'adminPinjam')->name('adminPinjam');
	Route::get('adminBayar', 'adminBayar')->name('adminBayar');
	Route::post('/admin', 'adminAcc')->name('adminAcc');
	Route::post('/adminLunas', 'adminAccLunas')->name('adminAccLunas');
	Route::post('/adminKonfir', 'adminKonfir')->name('adminKonfir');
	Route::delete('/{id}', 'destroy')->name('users.destroy');
});
// dapatkan session
Route::get('/getSession', function() {
   /*return [
   	'name' => session()->get('name'),
   	'age' => session()->get('age'),
   	'from' => session()->get('from'),
   ];*/
   return session()->all();
});

Route::controller(PinjamController::class)->middleware(['authenticate:user'])->group(function() {
	Route::get('/pinjam', 'getpinjam')->name('dataPinjam');
	Route::get('/pinjam/create', 'pinjamPage')->name('pinjamPage');
	Route::post('/pinjam', 'pinjaman')->name('pinjam.pinjaman');
	Route::post('/bayarFail', 'pembayaranFail')->name('pembayaranFail');
	Route::get('/{id}/edit', 'edit')->name('users.edit');
	Route::put('/{id}', 'update')->name('users.update');
});

Route::controller(BayarController::class)->middleware(['authenticate:user'])->group(function() {
	Route::get('/bayar', 'getBayar')->name('dataBayar');
	Route::post('/bayar', 'pembayaran')->name('pembayaran');
	Route::put('/{id}', 'konfirmasi')->name('konfirmasi');
	Route::get('/{id}/konfirPage', 'konfirPage')->name('konfirmasi.bayar');
	// Route::put('/{id}', 'update')->name('users.update');
});