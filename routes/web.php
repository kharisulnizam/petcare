<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AdminAnimalPostController;
use App\Http\Controllers\AdminAdoptionRequestController;
use App\Http\Controllers\AnimalPageController;
use App\Http\Controllers\AdoptionRequestController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserAdoptionRequestController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserAnimalPostController;

Route::get('/', [HomeController::class, 'landing'])->name('home');
Route::get('/katalog', [HomeController::class, 'index'])->middleware('auth')->name('catalog');

Route::middleware('auth')->group(function () {
    Route::get('/hewan/{animal}', [AnimalPageController::class, 'show'])->name('animals.show');
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/posting-hewan', [UserAnimalPostController::class, 'index'])->name('user.animal-posts.index');
    Route::get('/posting-hewan/buat', [UserAnimalPostController::class, 'create'])->name('user.animal-posts.create');
    Route::post('/posting-hewan', [UserAnimalPostController::class, 'store'])->name('user.animal-posts.store');
    Route::get('/pengajuan-saya', [UserAdoptionRequestController::class, 'index'])->name('user.adoptions.index');
    Route::get('/pengajuan-saya/{adoptionRequest}', [UserAdoptionRequestController::class, 'show'])->whereNumber('adoptionRequest')->name('user.adoptions.show');
    Route::post('/hewan/{animal}/favorit', [FavoriteController::class, 'toggle'])->name('animals.favorites.toggle');
    Route::get('/hewan/{animal}/adopsi', [AdoptionRequestController::class, 'create'])->name('adoptions.create');
    Route::post('/hewan/{animal}/adopsi', [AdoptionRequestController::class, 'store'])->name('adoptions.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/hewan')->name('dashboard');
    Route::get('/pengajuan', [AdminAdoptionRequestController::class, 'index'])->name('adoptions.index');
    Route::patch('/pengajuan/{adoptionRequest}', [AdminAdoptionRequestController::class, 'update'])->whereNumber('adoptionRequest')->name('adoptions.update');
    Route::get('/posting-hewan', [AdminAnimalPostController::class, 'index'])->name('animal-posts.index');
    Route::patch('/posting-hewan/{animal}', [AdminAnimalPostController::class, 'update'])->name('animal-posts.update');
    Route::resource('hewan', AnimalController::class)->except(['show'])->names('animals');
});
