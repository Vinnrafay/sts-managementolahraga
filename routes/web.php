<?php

use App\Http\Controllers\PinjemController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', function () {
    $query = Product::query();

    if (request('q')) {
        $query->where('nama_barang', 'like', '%' . request('q') . '%');
    }

    // count pending and approved pinjams per product
    $products = $query->withCount([
        'pinjams as pending_count' => function ($q) {
            $q->where('status', 'Pending');
        },
        'pinjams as approved_count' => function ($q) {
            $q->where('status', 'Disetujui');
        }
    ])->paginate(9);

    return view('welcome', compact('products'));
})->name('welcome');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (auth only)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Product CRUD
Route::resource('olahraga', ProductController::class);

// Peminjaman routes
Route::prefix('minjem')->name('minjem.')->group(function () {
    Route::get('/', [PinjemController::class, 'index'])->name('index');
    Route::get('/create/{id}', [PinjemController::class, 'create'])->name('create');
    Route::post('/', [PinjemController::class, 'store'])->name('store');

    // custom actions
    Route::post('/{id}/approve', [PinjemController::class, 'approve'])->name('approve');
    Route::post('/{id}/decline', [PinjemController::class, 'decline'])->name('decline');
    Route::post('/{id}/complete', [PinjemController::class, 'complete'])->name('complete');
});

require __DIR__.'/auth.php';
