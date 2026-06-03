<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserssController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\BookshelfsController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\LoansController;
use App\Http\Controllers\LoanDetailController;
use App\Http\Controllers\ReturnsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {

    // Users
    Route::get('/users', [UserssController::class, 'index'])->name('userss');      
    Route::get('/users/create', [UserssController::class, 'create'])->name('userss.create');
    Route::post('/users', [UserssController::class, 'store'])->name('userss.store');
    Route::get('/users/{id}/edit', [UserssController::class, 'edit'])->name('userss.edit');
    Route::match(['put','patch'], '/users/{id}', [UserssController::class, 'update'])->name('userss.update');
    Route::delete('/users/{id}', [UserssController::class, 'destroy'])->name('userss.destroy');

    // Categories
    Route::get('/categories', [CategoriesController::class, 'index'])->name('categories');   
    Route::get('/categories/create', [CategoriesController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoriesController::class, 'edit'])->name('categories.edit');
    Route::match(['put','patch'], '/categories/{id}', [CategoriesController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

    // Bookshelfs
    Route::get('/bookshelfs', [BookshelfsController::class, 'index'])->name('bookshelfs');
    Route::get('/bookshelfs/create', [BookshelfsController::class, 'create'])->name('bookshelfs.create');
    Route::post('/bookshelfs', [BookshelfsController::class, 'store'])->name('bookshelfs.store');
    Route::get('/bookshelfs/{id}/edit', [BookshelfsController::class, 'edit'])->name('bookshelfs.edit');
    Route::match(['put','patch'], '/bookshelfs/{id}', [BookshelfsController::class, 'update'])->name('bookshelfs.update');
    Route::delete('/bookshelfs/{id}', [BookshelfsController::class, 'destroy'])->name('bookshelfs.destroy');

    // Books
    Route::get('/books', [BooksController::class, 'index'])->name('books');       
    Route::get('/books/create', [BooksController::class, 'create'])->name('books.create');
    Route::post('/books', [BooksController::class, 'store'])->name('books.store');
    Route::get('/books/{id}/edit', [BooksController::class, 'edit'])->name('books.edit');
    Route::match(['put','patch'], '/books/{id}', [BooksController::class, 'update'])->name('books.update');
    Route::delete('/books/{id}', [BooksController::class, 'destroy'])->name('books.destroy');
    Route::get('/books/print', [BooksController::class, 'print'])->name('books.print');
    Route::get('/books/export', [BooksController::class, 'export'])->name('books.export');
    Route::post('/books/import', [BooksController::class, 'import'])->name('books.import');

    // Loans
    Route::get('/loans', [LoansController::class, 'index'])->name('loans');
    Route::get('/loans/create', [LoansController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoansController::class, 'store'])->name('loans.store');
    Route::get('/loans/{id}/edit', [LoansController::class, 'edit'])->name('loans.edit');
    Route::match(['put','patch'], '/loans/{id}', [LoansController::class, 'update'])->name('loans.update');
    Route::delete('/loans/{id}', [LoansController::class, 'destroy'])->name('loans.destroy');
 
    // Loan Detail
    Route::get('/loan-details', [LoanDetailController::class, 'index'])->name('loan-detail');
    Route::get('/loan-details/create', [LoanDetailController::class, 'create'])->name('loan-detail.create');
    Route::post('/loan-details', [LoanDetailController::class, 'store'])->name('loan-detail.store');
    Route::get('/loan-details/{id}/edit', [LoanDetailController::class, 'edit'])->name('loan-detail.edit');
    Route::match(['put', 'patch'], '/loan-details/{id}', [LoanDetailController::class, 'update'])->name('loan-detail.update');
    Route::delete('/loan-details/{id}', [LoanDetailController::class, 'destroy'])->name('loan-detail.destroy');

    // Returns
    Route::get('/returns', [ReturnsController::class, 'index'])->name('returns');
    Route::get('/returns/create', [ReturnsController::class, 'create'])->name('returns.create');
    Route::post('/returns', [ReturnsController::class, 'store'])->name('returns.store');
    Route::get('/returns/{id}/edit', [ReturnsController::class, 'edit'])->name('returns.edit');
    Route::match(['put','patch'], '/returns/{id}', [ReturnsController::class, 'update'])->name('returns.update');
    Route::delete('/returns/{id}', [ReturnsController::class, 'destroy'])->name('returns.destroy');

});

require __DIR__.'/auth.php';