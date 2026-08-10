<?php

use App\Http\Controllers\AlumnoPlantillaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/alumnos/plantilla', AlumnoPlantillaController::class)
    ->middleware(['web', 'auth'])
    ->name('alumnos.plantilla');
