<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\IdentitasController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\JenisPengajuanController;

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

Route::get('/', function () {
    return redirect(route('login'));
});

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->middleware('guest')->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('guest')->name('register.submit');

Route::post('/login', [LoginController::class, 'login'])->middleware('guest')->name('login.submit');
Route::get('/login', [LoginController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::prefix('/')
    ->middleware('auth')
    ->group(function () {
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);

        Route::resource('users', UserController::class);
        Route::get('all-identitas', [
            IdentitasController::class,
            'index',
        ])->name('all-identitas.index');
        Route::post('all-identitas', [
            IdentitasController::class,
            'store',
        ])->name('all-identitas.store');
        Route::get('all-identitas/create', [
            IdentitasController::class,
            'create',
        ])->name('all-identitas.create');
        Route::get('all-identitas/{identitas}', [
            IdentitasController::class,
            'show',
        ])->name('all-identitas.show');
        Route::get('all-identitas/{identitas}/edit', [
            IdentitasController::class,
            'edit',
        ])->name('all-identitas.edit');
        Route::put('all-identitas/{identitas}', [
            IdentitasController::class,
            'update',
        ])->name('all-identitas.update');
        Route::delete('all-identitas/{identitas}', [
            IdentitasController::class,
            'destroy',
        ])->name('all-identitas.destroy');

        Route::get('/warga-identitas', [IdentitasController::class, 'wargaIdentitas'])->name('warga-identitas');
        Route::post('/warga-identitas', [IdentitasController::class, 'wargaStore'])->name('warga-identitas.store');
        Route::get('/warga-identitas/edit', [IdentitasController::class, 'wargaEdit'])->name('warga-identitas.edit');
        Route::put('/warga-identitas', [IdentitasController::class, 'wargaUpdate'])->name('warga-identitas.update');

        Route::resource('jenis-pengajuans', JenisPengajuanController::class);
        Route::resource('pengajuans', PengajuanController::class);
        Route::resource('surats', SuratController::class);
        Route::get('surats/{pengajuan}/create', [SuratController::class, 'create'])->name('surats.create');
        Route::get('surats/{surats}/edit', [SuratController::class, 'edit'])->name('surats.edit');
        Route::get('surats/{surats}', [SuratController::class, 'show'])->name('surats.show');

        Route::patch('/pengajuans/{pengajuan}/approve', [
            PengajuanController::class,
            'approve'
        ])->name('pengajuans.approve');

        Route::patch('/pengajuans/{pengajuan}/reject', [
            PengajuanController::class,
            'reject'
        ])->name('pengajuans.reject');

        Route::patch('/surats/{surat}/approve', [
            SuratController::class,
            'approve'
        ])->name('surats.approve');

        Route::patch('/surats/{surat}/reject', [
            SuratController::class,
            'reject'
        ])->name('surats.reject');
        Route::get('/surats/{surat}/download',
            [SuratController::class, 'download']
        )->name('surats.download');
    });
