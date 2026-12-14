<?php

use App\Http\Controllers\InstrukturController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/instruktur');

Route::resource('instruktur', InstrukturController::class)->except(['show']);

// Endpoint API untuk praktikum deployment
Route::get('/api/instruktur', function () {
    return \App\Models\Instruktur::all();
});
