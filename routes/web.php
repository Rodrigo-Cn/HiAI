<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (app()->isLocal()) {
        Auth::loginUsingId(1);

        return redirect('dashboard');
    }

    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::prefix('questions')->name('questions.')->group(function () {
        Route::get('/', [QuestionController::class, 'index'])->name('index');
        Route::get('/edit/{question}', [QuestionController::class, 'edit'])->name('edit');
        Route::put('/{question}', [QuestionController::class, 'update'])->name('update');
        Route::post('/', [QuestionController::class, 'store'])->name('store');
        Route::delete('/{question}', [QuestionController::class, 'destroy'])->name('destroy');
        Route::post('/like/{question}', [QuestionController::class, 'like'])->name('like');
        Route::post('/unlike/{question}', [QuestionController::class, 'unlike'])->name('unlike');
        Route::put('/publish/{question}', [QuestionController::class, 'publish'])->name('publish');
        Route::put('/archive/{question}', [QuestionController::class, 'archive'])->name('archive');
        Route::put('/restore/{question}', [QuestionController::class, 'restore'])
            ->name('restore')
            ->withTrashed();
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', DashboardController::class)->middleware(['verified'])->name('dashboard');
});

require __DIR__.'/auth.php';
