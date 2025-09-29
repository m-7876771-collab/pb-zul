<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelajarController;

// 👉 Redirect user ke senarai pelajar bila buka localhost
Route::get('/', function () {
    return redirect()->route('pelajar.index');
});

// 👉 Route CRUD untuk Pelajar (Create, Read, Update, Delete)
Route::resource('pelajar', PelajarController::class);
