<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\GenresController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index'])->name('home');


// ================= AUTH (Guest) =================
Route::middleware(['guest'])->group(function () {

    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/register', [AuthController::class, 'register'])->name('auth.register');

    Route::post('/login', [AuthController::class, 'actionlogin'])->name('actionlogin');
    Route::post('/register', [AuthController::class, 'actionregister'])->name('action.register');

});


// ================= AUTH (Login) =================
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // ===== GENRE =====
    Route::get('/genre', [GenresController::class, 'index'])->name('genre.index');
    Route::get('/genre/create', [GenresController::class, 'create'])->name('genre.create');
    Route::post('/genre/create', [GenresController::class, 'store'])->name('genre.store');
    Route::get('/genre/edit/{id}', [GenresController::class, 'edit'])->name('genre.edit');
    Route::put('/genre/edit/{id}', [GenresController::class, 'update'])->name('genre.update');
    Route::delete('/genre/delete/{id}', [GenresController::class, 'destroy'])->name('genre.destroy');


    // ===== AUTHORS =====
    Route::get('/authors', [AuthorsController::class, 'index'])->name('penulis.index');
    Route::get('/authors/create', [AuthorsController::class, 'create'])->name('penulis.create');
    Route::post('/authors/create', [AuthorsController::class, 'store'])->name('penulis.store');
    Route::get('/authors/show/{id}', [AuthorsController::class, 'show'])->name('penulis.show');
    Route::delete('/authors/delete/{id}', [AuthorsController::class, 'destroy'])->name('penulis.destroy');
    Route::get('/authors/edit/{id}', [AuthorsController::class, 'edit'])->name('penulis.edit');
    Route::put('/authors/update/{id}', [AuthorsController::class, 'update'])->name('penulis.update');


    // ===== BOOKS =====
    Route::get('/books', [BooksController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BooksController::class, 'create'])->name('books.create');
    Route::post('/books/create', [BooksController::class, 'store'])->name('books.store');
    Route::get('/books/detail/{id}', [BooksController::class, 'detail'])->name('books.detail');
    Route::get('/books/edit/{id}', [BooksController::class, 'edit'])->name('books.edit');
    Route::delete('/books/delete/{id}', [BooksController::class, 'destroy'])->name('books.delete');
    Route::put('/books/update/{id}', [BooksController::class, 'update'])->name('books.update');

});