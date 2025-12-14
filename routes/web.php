<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\WantReadController;
use App\Http\Controllers\TransactionController;

// beranda
Route::get('/', [BookController::class, 'home'])->name('home');

//menampilkan semua buku
Route::get('/home/books', [BookController::class, 'homeAllBooks'])->name('home.books');

Route::middleware('isUser')->prefix('transactions')->name('transactions.')->group(function () {
    Route::get('/', [TransactionController::class, 'index'])->name('index');
    Route::post('/', [TransactionController::class, 'store'])->name('store');
    Route::post('payment', [TransactionController::class, 'payment'])->name('payment');
    Route::get('{transactionId}/order', [TransactionController::class, 'order'])->name('order');
    Route::get('{transactionId}/payment', [TransactionController::class, 'paymentPage'])->name('payment.page');
    Route::patch('{transactionId}/proof', [TransactionController::class, 'uploadProof'])->name('proof');
    Route::get('{transactionId}/receipt', [TransactionController::class, 'receipt'])->name('receipt');
    Route::get('{transactionId}/pdf', [TransactionController::class, 'exportPdf'])->name('export_pdf');
});


// Route::get('/', function () {
//     return view('home');
// })->name('home');
Route::get('/categories/{id}', [BookController::class, 'detail'])->name('categories.detail');

Route::middleware('isGuest')->group(function () {
    //authentication
    Route::get('/login', function () {
        return view('login');
    })->name('login');
    Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');

    Route::get('/signup', function () {
        return view('signup');
    })->name('signup');
    Route::post('/signup', [UserController::class, 'signUp'])->name('signup.add');

});

Route::middleware('auth')->post('/books/{id}/wantread', [WantReadController::class, 'toggle'])->name('book.wantread');
Route::middleware('auth')->get('/want-to-read', [WantReadController::class, 'index'])->name('wantread.index');



Route::middleware('auth')->group(function () {
Route::get('/profile', [UserController::class, 'showProfile'])->name('profile.show');
Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

//admin
Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/chart-buku', [TransactionController::class, 'chartDataBuku'])->name('chart.buku');
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    //buku
    Route::prefix('/books')->name('books.')->group(function () {
        Route::get('/', [BookController::class, 'index'])->name('index');
        Route::get('/create', [BookController::class, 'create'])->name('create');
        Route::post('/store', [BookController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [BookController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [BookController::class, 'update'])->name('update');
        Route::delete('delete/{id}', [BookController::class, 'destroy'])->name('delete');
        Route::get('/export', [BookController::class, 'exportBooks'])->name('export');
        Route::get('/datatables', [BookController::class, 'datatables'])->name('datatables');
    });

    //pengguna
    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
    });

});

//review
Route::middleware('auth')->post('/reviews/{book}', [ReviewController::class, 'store'])->name('reviews.store');

Route::middleware('isAuthor')->prefix('/author')->name('author.')->group(function () {
    Route::get('/dashboard', function () {
        return view('author.dashboard');
    })->name('dashboard');
    Route::prefix('books_author/')->name('books_author.')->group(function () {
        Route::get('/', [BookController::class, 'index'])->name('index');
        Route::get('/create', [BookController::class, 'create'])->name('create');
        Route::post('/store', [BookController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [BookController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [BookController::class, 'update'])->name('update');
        Route::delete('delete/{id}', [BookController::class, 'destroy'])->name('delete');
        Route::get('/export', [BookController::class, 'exportAuthorBooks'])->name('export');
        Route::get('/trash', [BookController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [BookController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [BookController::class, 'deletePermanent'])->name('delete_permanent');
    });
});



