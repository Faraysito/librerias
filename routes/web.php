<?php

use App\Http\Controllers\LibreriaController;
use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/nosotros', [LibreriaController::class, 'index'])->name('nosotros');
Route::get('/catalogo', [LibroController::class, 'catalogo'])->name('catalogo');

Route::get('/contacto', function () {
    return view('contacto');
});

Auth::routes(['reset' => false, 'confirm' => false]);

Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');
Route::post('/libros/add_libro', [LibroController::class, 'addLibro'])->name('libros.add');
Route::get('/libros/editar_libro/{idLibro}', [LibroController::class, 'editarLibro'])->name('libros.editar');
Route::post('/libros/guardar_edit_libro', [LibroController::class, 'guardarEdicionLibro'])->name('libros.guardar');
Route::delete('/libros/eliminar/{idLibro}', [LibroController::class, 'eliminarLibro'])->name('libros.eliminar');
