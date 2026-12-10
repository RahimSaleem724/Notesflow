<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('notes/favorites', [NoteController::class, 'favorites'])->name('notes.favorites');
    Route::get('notes/archive', [NoteController::class, 'archive'])->name('notes.archive');
    Route::get('notes/trash', [NoteController::class, 'trash'])->name('notes.trash');
    Route::delete('notes/trash/empty', [NoteController::class, 'emptyTrash'])->name('notes.trash.empty');
    Route::patch('notes/{id}/restore', [NoteController::class, 'restore'])->name('notes.restore');
    Route::delete('notes/{id}/force-delete', [NoteController::class, 'forceDelete'])->name('notes.force-delete');

    Route::patch('notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');
    Route::patch('notes/{note}/favorite', [NoteController::class, 'toggleFavorite'])->name('notes.favorite');
    Route::patch('notes/{note}/archive', [NoteController::class, 'toggleArchive'])->name('notes.archive.toggle');
    Route::patch('notes/{note}/color', [NoteController::class, 'updateColor'])->name('notes.color');

    Route::resource('notes', NoteController::class);
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('tags', TagController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
