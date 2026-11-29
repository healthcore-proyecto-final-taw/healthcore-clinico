<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExpedienteController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\RecargaController;
use App\Http\Controllers\RecetaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return session('medico_token')
        ? redirect()->route('panel')
        : redirect()->route('login');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware('medico')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/panel', function () {
        return view('home');
    })->name('panel');

    Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::get('/pacientes/crear', [PacienteController::class, 'create'])->name('pacientes.create');
    Route::post('/pacientes', [PacienteController::class, 'store'])->name('pacientes.store');
    Route::get('/pacientes/{id}', [PacienteController::class, 'show'])->name('pacientes.show');

    Route::get('/pacientes/{id}/expedientes/crear', [ExpedienteController::class, 'create'])->name('expedientes.create');
    Route::post('/pacientes/{id}/expedientes', [ExpedienteController::class, 'store'])->name('expedientes.store');

    Route::get('/pacientes/{id}/recetas/crear', [RecetaController::class, 'create'])->name('recetas.create');
    Route::post('/pacientes/{id}/recetas', [RecetaController::class, 'store'])->name('recetas.store');
    Route::get('/pacientes/{id}/recetas/emitida', [RecetaController::class, 'emitida'])->name('recetas.emitida');

    Route::get('/pacientes/{id}/recargas/crear', [RecargaController::class, 'create'])->name('recargas.create');
    Route::post('/pacientes/{id}/recargas', [RecargaController::class, 'store'])->name('recargas.store');
});
