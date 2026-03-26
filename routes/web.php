<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\QaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\AdminSpeakerController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminQaController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/',          [HomeController::class,    'index'])->name('home');
Route::get('/sessions',  [SessionController::class, 'index'])->name('sessions');
Route::post('/sessions/register', [SessionController::class, 'register'])->name('sessions.register');
Route::get('/speakers',  [SpeakerController::class, 'index'])->name('speakers');
Route::get('/map',       [MapController::class,     'index'])->name('map');
Route::get('/qa',        [QaController::class,      'index'])->name('qa');
Route::post('/qa/submit',[QaController::class,      'submit'])->name('qa.submit');

/*
|--------------------------------------------------------------------------
| Admin Routes (auth + admin middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Sessions CRUD
    Route::get('/sessions',                    [AdminSessionController::class, 'index'])->name('sessions');
    Route::get('/sessions/create',             [AdminSessionController::class, 'create'])->name('sessions.create');
    Route::post('/sessions',                   [AdminSessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{session}/edit',     [AdminSessionController::class, 'edit'])->name('sessions.edit');
    Route::put('/sessions/{session}',          [AdminSessionController::class, 'update'])->name('sessions.update');
    Route::delete('/sessions/{session}',       [AdminSessionController::class, 'destroy'])->name('sessions.destroy');

    // Speakers CRUD
    Route::get('/speakers',                    [AdminSpeakerController::class, 'index'])->name('speakers');
    Route::get('/speakers/create',             [AdminSpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/speakers',                   [AdminSpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/speakers/{speaker}/edit',     [AdminSpeakerController::class, 'edit'])->name('speakers.edit');
    Route::put('/speakers/{speaker}',          [AdminSpeakerController::class, 'update'])->name('speakers.update');
    Route::delete('/speakers/{speaker}',       [AdminSpeakerController::class, 'destroy'])->name('speakers.destroy');

    // Q&A / MCQ responses
    Route::get('/qa',     [AdminQaController::class,   'index'])->name('qa');

    // User Responses
    Route::get('/users',  [AdminUserController::class, 'index'])->name('users');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze / Jetstream / manual)
|--------------------------------------------------------------------------
*/
// If using Laravel Breeze, the auth routes are loaded automatically.
// Otherwise, define them here:
Route::get('/login',  [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout',[\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register',[\App\Http\Controllers\Auth\RegisterController::class, 'register']);
