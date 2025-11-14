<?php

use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/notes');
});


Route::middleware(['auth'])->group(function () {

    Route::middleware('admin')->group(function () {
        Route::get('notes/create', [NoteController::class, 'create'])->name('notes.create');
        Route::post('notes', [NoteController::class, 'store'])->name('notes.store');
        Route::get('notes/{id}/edit', [NoteController::class, 'edit'])->name('notes.edit');
        Route::put('notes/{id}', [NoteController::class, 'update'])->name('notes.update');
        Route::delete('notes/{id}', [NoteController::class, 'destroy'])->name('notes.destroy');
    });

    // این باید آخر قرار بگیرد
    Route::get('notes', [NoteController::class, 'index'])->name('notes.index');
    Route::get('notes/{note}', [NoteController::class, 'show'])->name('notes.show');
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
