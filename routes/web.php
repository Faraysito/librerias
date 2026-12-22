<?php
use App\Http\Controllers\LibreriaController;
use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
// ---------- Página pública ----------
Route::get('/', function () {
return view('welcome');
});
Route::get('/nosotros', [LibreriaController::class, 'index'])->name('nosotros');
Route::get('/catalogo', [LibroController::class, 'catalogo'])->name('catalogo');
Route::get('/contacto', function () {
return view('contacto');
});
// ---------- Login y registro (sin recuperar contraseña, porque no hay correo configurado) ----------
Auth::routes(['reset' => false, 'confirm' => false]);
// ---------- Sistema ----------
// listar y filtrar
Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');
// agregar
Route::post('/libros/add_libro', [LibroController::class, 'addLibro'])->name('libros.add');
// editar: primero pide los datos, después los guarda
Route::get('/libros/editar_libro/{idLibro}', [LibroController::class, 'editarLibro'])->name('libros.editar');
Route::post('/libros/guardar_edit_libro', [LibroController::class, 'guardarEdicionLibro'])->name('libros.guardar');
// eliminar
Route::delete('/libros/eliminar/{idLibro}', [LibroController::class, 'eliminarLibro'])->name('libros.eliminar');