<?php

use App\Http\Controllers\Admin\BaseController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ManageController;
use App\Http\Controllers\Admin\ResponController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\User\ComplainController;
use App\Http\Controllers\User\dashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


   
Auth::routes(['verify' => true]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ini akses tamu = gausah login bisa liat loading page
Route::controller(FrontController::class)->group(function(){
    Route::get('/', 'index')->name('index.front');
});



// ini route admin
Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function(){
    Route::controller(BaseController::class)->group(function(){
        Route::get('/home', 'index')->name('index.home');
    });
    Route::controller(UserController::class)->group(function(){
        Route::get('/data-user', 'dataUser')->name('index.user');
        Route::get('/data-user/form-user', 'createUser')->name('index.create.user');
        Route::post('/data-user/form-user/create', 'tambahUser')->name('index.tambah.user');
        Route::get('/data-user/form-user/edit/{id}', 'editUser')->name('index.edit.user');
        Route::put('/data-user/form-user/update/{id}', 'updateUser')->name('index.update.user');
        Route::delete('/data-user/form-user/delete', 'deleteUser')->name('index.delete.user');
        Route::get('/data-user/form-user/show', 'showUser')->name('index.show.user');
       
    });
    Route::controller(KategoriController::class)->group(function(){
        Route::get('/kategori', 'kategori')->name('index.kategori');
        Route::post('/kategori/create', 'kategoriCreate')->name('index.kategori.create');
        Route::put('/kategori/update', 'kategoriUpdate')->name('index.kategori.update');
        Route::delete('/kategori/hapus', 'kategoriHapus')->name('index.kategori.hapus');
    });
    Route::controller(ManageController::class)->group(function(){
        Route::get('/manage/complain/perlu-diperiksa', 'manageCom')->name('index.manage.complain');
        Route::get('/manage/complain/dalam-proses', 'ComProses')->name('complain.proses');
        Route::get('/manage/complain/selesai', 'ComSelesai')->name('complain.selesai');
        Route::get('/complain/ditolak','ditolak')->name('complain.ditolak');
        Route::put('/manage/complain/update/{id}', 'manageComUp')->name('manage.complain.update');
        Route::put('/manage/complain/show', 'manageComShow')->name('manage.complain.show');

    });
    Route::controller(ResponController::class)->group(function(){
        Route::get('/respon', 'respon')->name('index.respon');
        Route::get('/tambah/respon/{complain_id}', 'responTambah')->name('respon.tambah');
        Route::post('/create/respon', 'responCreate')->name('respon.create');
        Route::get('/lihat/respon', 'responLihat')->name('respon.lihat');
        Route::put('/edit/respon', 'responEdit')->name('respon.edit');
        Route::delete('/hapus/respon', 'responHapus')->name('respon.hapus');
        Route::get('/respon/form', [ResponController::class, 'form'])->name('respon.form');
        Route::get('/respon/form/{complain_id}', [ResponController::class, 'showForm'])->name('respon.form');

    });
});

// ini untuk user

Route::prefix('user')->middleware(['auth', 'isUser'])->group(function(){
    Route::controller(dashboardController::class)->group(function(){
        Route::get('/home', 'index')->name('index.user.home');
        Route::get('/profile', 'profile')->name('profile.user.home');
        Route::get('/tanggapan-komplen', 'response')->name('response.show');
    });
    Route::resource('complain', ComplainController::class);
});