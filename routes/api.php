<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgendaController;

// Route API Agenda
Route::resource('agenda', AgendaController::class);
