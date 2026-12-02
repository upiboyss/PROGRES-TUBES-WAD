<?php

use App\Http\Controllers\InstrukturController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/instruktur');

Route::resource('instruktur', InstrukturController::class)->except(['show']);
