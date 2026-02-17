<?php

use App\Http\Controllers\GugatanController;
use Illuminate\Support\Facades\Route;

// routes/web.php

Route::get('/', [GugatanController::class, 'index'])->name('gugatan.index');
Route::get('/gugatan/create/{jenis}', [GugatanController::class, 'create'])->name('gugatan.create');
Route::post('/gugatan/store', [GugatanController::class, 'store'])->name('gugatan.store');
Route::get('/gugatan/download/{file}', [GugatanController::class, 'downloadDirect'])->name('gugatan.download.direct');