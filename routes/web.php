<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EntryController;

Route::get('/', [EntryController::class, 'index'])->name('entries.index');
Route::post('/', [EntryController::class, 'store'])->name('entries.store');
