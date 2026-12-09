<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\EspecialidadController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar'])->middleware('throttle:3,1')->name('registro.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::post('/pacientes', [PacienteController::class, 'guardar'])->name('pacientes.guardar');
    Route::get('/pacientes/{id}/editar', [PacienteController::class, 'editar'])->name('pacientes.editar');
    Route::put('/pacientes/{id}', [PacienteController::class, 'actualizar'])->name('pacientes.actualizar');
    Route::delete('/pacientes/{id}', [PacienteController::class, 'eliminar'])->name('pacientes.eliminar');

    Route::get('/medicos', [MedicoController::class, 'index'])->name('medicos.index');
    Route::post('/medicos', [MedicoController::class, 'guardar'])->name('medicos.guardar');
    Route::get('/medicos/{id}/editar', [MedicoController::class, 'editar'])->name('medicos.editar');
    Route::put('/medicos/{id}', [MedicoController::class, 'actualizar'])->name('medicos.actualizar');
    Route::delete('/medicos/{id}', [MedicoController::class, 'eliminar'])->name('medicos.eliminar');

    Route::get('/especialidades', [EspecialidadController::class, 'index'])->name('especialidades.index');
    Route::post('/especialidades', [EspecialidadController::class, 'guardar'])->name('especialidades.guardar');
    Route::get('/especialidades/{id}/editar', [EspecialidadController::class, 'editar'])->name('especialidades.editar');
    Route::put('/especialidades/{id}', [EspecialidadController::class, 'actualizar'])->name('especialidades.actualizar');
    Route::delete('/especialidades/{id}', [EspecialidadController::class, 'eliminar'])->name('especialidades.eliminar');
});