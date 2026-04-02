<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\MemberController;

Route::get('/', fn() => redirect()->route('books.index'))->name('home');

// ─── Auth Routes (Requirement #1) ────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Book Catalogue (Requirement #8 - public view) ───────────────────────────
Route::get('/books', [BookController::class, 'index'])->name('books.index');

// ─── Book Management - Admin & Librarian only (Requirements #6, #7) ──────────
Route::middleware(['auth', 'role:Admin,Librarian'])->group(function () {
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
});

// ─── Member Routes (Requirements #9, #10, #11, #12, #13, #14) ───────────────
Route::middleware(['auth', 'role:Member'])->group(function () {
    Route::post('/books/{book}/borrow', [BorrowController::class, 'borrow'])->name('books.borrow');
    Route::post('/borrowings/{borrowing}/return', [BorrowController::class, 'return'])->name('borrowings.return');
    Route::get('/profile', [MemberController::class, 'profile'])->name('member.profile');
});

// ─── Admin & Librarian Members View (Requirement #5) ─────────────────────────
Route::middleware(['auth', 'role:Admin,Librarian'])
    ->get('/members', [AdminController::class, 'members'])
    ->name('members');

// ─── Admin Only Routes (Requirements #3, #4) ─────────────────────────────────
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/roles', [AdminController::class, 'roles'])->name('roles');
    Route::get('/members', [AdminController::class, 'members'])->name('members');
    Route::get('/members/{userId}/activity', [AdminController::class, 'viewMemberActivity'])->name('member.activity');
    Route::get('/librarian/create', [AdminController::class, 'showCreateLibrarian'])->name('librarian.create');
    Route::post('/librarian', [AdminController::class, 'createLibrarian'])->name('librarian.store');
});
