<?php

use App\Http\Controllers\users as n1;
use App\Livewire\Pages\Admin\Detail;
use App\Livewire\Pages\Users\Home as UsersHome;
use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\Users\Materi as Materi1;
use App\Livewire\Components\Users\Chatbot;
use App\Livewire\Pages\Users\Materi\Ar\Cerebellum as ArCerebellum;
use App\Livewire\Pages\Users\Materi\Ar\OtakKanan as ArOtakKanan;
use App\Livewire\Pages\Users\Materi\Ar\OtakKiri as ArOtakKiri;
use App\Livewire\Pages\Users\Materi\Vr\Cerebellum;
use App\Livewire\Pages\Users\Materi\Vr\OtakKanan;
use App\Livewire\Pages\Users\Materi\Vr\OtakKiri;
use App\Livewire\Pages\Users\MateriAR;
use App\Http\Controllers\Auth\GoogleController;
use App\Livewire\Pages\Admin\PretestAd;
use App\Http\Controllers\admin\crudPretest;
use App\Livewire\Pages\Admin\PosttestAd;
use App\Http\Controllers\admin\crudPosttest;
use App\Http\Controllers\admin\manageUsers;
use App\Http\Controllers\printNilai;
use App\Livewire\Pages\Admin\ControlPage;
use App\Livewire\Pages\Admin\ListUsers;
use App\Livewire\Pages\Admin\JawabanUsers;
use Livewire\Livewire;

Route::get('auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'callback']);
Route::view('/', 'welcome')->name('unlog');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('/dashboard', '/home')->name('dashboard');
    Route::post('/logout', [n1::class, 'logout'])->name('logout');
    Route::get('/home', UsersHome::class)->name('home');
    Route::redirect('/otak3d', '/otak3d/utuh')->name('otak3d');
    Route::get('/otak3d/utuh', Materi1::class)->name('materi1');
    Route::get('/chatbot', Chatbot::class)->name('chatbot');
    Route::get('/otak3d/otakkanan', OtakKanan::class)->name('otakkanan');
    Route::get('/otak3d/otakkiri', OtakKiri::class)->name('otakkiri');
    Route::get('/otak3d/otakcerebellum', Cerebellum::class)->name('otakcerebellum');
    Route::get('/otak3d/utuh/AR', MateriAR::class)->name('otak3dAR');
    Route::get('/otak3d/otakkanan/AR', ArOtakKanan::class)->name('otakkananAR');
    Route::get('/otak3d/otakkiri/AR', ArOtakKiri::class)->name('otakkiriAR');
    Route::get('/otak3d/otakcerebellum/AR', ArCerebellum::class)->name('otakcerebellumAR');
    Route::get('/posttest', App\Livewire\pages\Users\Posttest::class)->name('posttest');
    Route::get('/pretest', App\Livewire\pages\Users\Pretest::class)->name('pretest');

});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/page-management', ControlPage::class)->name('admin.page-management');
    Route::get('/printNilai', [printNilai::class, 'rekapNilaiDanCetakPdf']);
    Route::get('/admin/home', App\Livewire\Pages\Admin\HomeAd::class)->name('admin.home');
    Route::get('/admin/crudpretest', PretestAd::class)->name('admin.crud-pretest');
    Route::prefix('admin/pretest')->group(function () {
        Route::post('/store', [crudPretest::class, 'store'])->name('pretest.store');
        Route::put('/update/{id}', [crudPretest::class, 'update'])->name('pretest.update');
        Route::get('/edit/{id}', [crudPretest::class, 'editJson'])->name('pretest.editJson');
        Route::delete('/delete/{question}', [crudPretest::class, 'destroy'])->name('pretest.destroy');
        Route::get('/questions/{id}/edit-json', [crudPretest::class, 'editJson']);
    });
    Route::get('/admin/posttest', PosttestAd::class)->name('admin.crud-posttest');
    Route::prefix('admin/posttest')->group(function () {
        Route::post('/store', [crudPosttest::class, 'store'])->name('posttest.store');
        Route::put('/update/{id}', [crudPosttest::class, 'update'])->name('posttest.update');
        Route::delete('/delete/{id}', [crudPosttest::class, 'destroy'])->name('posttest.destroy');
        Route::get('/edit/{id}', [crudPosttest::class, 'editJson'])->name('posttest.editJson');
    });
    Route::get('/admin/list-users', App\Livewire\Pages\Admin\ListUsers::class)->name('admin.list-users');
    Route::get('/admin/akun', ListUsers::class)->name('admin.akun');
    Route::delete('/admin/akun/{id}', [manageUsers::class, 'destroy'])->name('admin.akun.hapus');
    Route::delete('/admin/reset-posttest/{id}', [manageUsers::class, 'resetPosttest'])->name('admin.resetPosttest');
    Route::patch('/admin/akun/{id}/peran', [manageUsers::class, 'ubahPeran'])->name('admin.akun.ubahPeran');
    Route::patch('/admin/akun/{id}/reset-jawaban', [manageUsers::class, 'resetJawaban'])->name('admin.akun.resetJawaban');
    Route::patch('/admin/akun/reset-semua-jawaban', [manageUsers::class, 'resetSemuaJawaban'])->name('admin.akun.resetSemuaJawaban');
    Route::get('/admin/jawabanuser', JawabanUsers::class)->name('admin.jawaban-user');
    Route::prefix('admin')->group(function () {
        Route::get('/detail/{id}', JawabanUsers::class)->name('admin.detail');
        Route::get('/detail/{id}/{tipe}', Detail::class)->name('admin.detail.livewire');

    });

});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__ . '/auth.php';
