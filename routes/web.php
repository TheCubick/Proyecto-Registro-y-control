<?php

use App\Http\Controllers\homecontroller;
use App\Http\Controllers\Departmentscontroller;
use App\Http\Controllers\UserController;
use App\Models\departments;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\VisitController;
use Illuminate\Routing\Route as RoutingRoute;

// Inicio: controlador de acción única (__invoke).
Route::get('/', homecontroller::class);

// ---- DEPARTAMENTOS ----
// Misma estructura en los 3 módulos: listado, crear, guardar, ver, editar, actualizar y eliminar.
// URLs en español, nombres de ruta en inglés (`departments.index`) y `{id}` sin route-model binding.
Route::get('/departamentos', [Departmentscontroller::class, 'index'])->name('departments.index');
Route::get('/departamentos/crear', [Departmentscontroller::class, 'create'])->name('departments.create');
Route::post('/departamentos', [Departmentscontroller::class, 'store'])->name('departments.store');
Route::get('/departamentos/{id}', [Departmentscontroller::class, 'show'])->name('departments.show');
Route::get('/departamentos/{id}/editar', [Departmentscontroller::class, 'edit'])->name('departments.edit');
Route::put('/departamentos/{id}', [Departmentscontroller::class, 'update'])->name('departments.update');
Route::delete('/departamentos/{id}', [Departmentscontroller::class, 'destroy'])->name('departments.destroy');


// ---- VISITANTES ----
Route::get('/visitantes', [VisitorController::class, 'index'])->name('visitors.index');
Route::get('/visitantes/crear', [VisitorController::class, 'create'])->name('visitors.create');
Route::post('/visitantes', [VisitorController::class, 'store'])->name('visitors.store');
Route::get('/visitantes/{id}', [VisitorController::class, 'show'])->name('visitors.show');
Route::get('/visitantes/{id}/editar', [VisitorController::class, 'edit'])->name('visitors.edit');
Route::put('/visitantes/{id}', [VisitorController::class, 'update'])->name('visitors.update');
Route::delete('/visitantes/{id}', [VisitorController::class, 'destroy'])->name('visitors.destroy');


// ---- VISITAS ----
Route::get('/visitas', [VisitController::class, 'index'])->name('visits.index');
Route::get('/visitas/crear', [VisitController::class, 'create'])->name('visits.create');
Route::post('/visitas', [VisitController::class, 'store'])->name('visits.store');
Route::get('/visitas/{id}', [VisitController::class, 'show'])->name('visits.show');
Route::get('/visitas/{id}/editar', [VisitController::class, 'edit'])->name('visits.edit');
Route::put('/visitas/{id}', [VisitController::class, 'update'])->name('visits.update');
Route::delete('/visitas/{id}', [VisitController::class, 'destroy'])->name('visits.destroy');

// ---- USUARIOS (Admin, Recepcionista, Guardia) ----
Route::get('/usuarios', [UserController::class, 'index'])->name('users.index');
Route::get('/usuarios/crear', [UserController::class, 'create'])->name('users.create');
Route::post('/usuarios', [UserController::class, 'store'])->name('users.store');
Route::get('/usuarios/{id}', [UserController::class, 'show'])->name('users.show');
Route::get('/usuarios/{id}/editar', [UserController::class, 'edit'])->name('users.edit');
Route::put('/usuarios/{id}', [UserController::class, 'update'])->name('users.update');
Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('users.destroy');
