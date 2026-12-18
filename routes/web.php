<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('books.index'));

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Member loans
    Route::get('/my/loans', [LoanController::class, 'myLoans'])->name('loans.my');

    // Protected book actions (must come before public books/{book})
    Route::resource('books', BookController::class)->except(['index', 'show']);
    Route::post('/books/{book}/borrow', [BookController::class, 'borrow'])->name('books.borrow');
});

// Public book catalogue
Route::resource('books', BookController::class)->only(['index', 'show']);

// Librarian desk (librarian or admin)
Route::middleware(['auth', 'role:librarian,admin'])->group(function () {
    Route::get('/desk', [LoanController::class, 'desk'])->name('desk.index');
    Route::patch('/loans/{loan}/return', [LoanController::class, 'markReturned'])->name('loans.return');
});

// Admin user management (admin only)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    });

require __DIR__.'/auth.php';
