<?php
namespace App\Http\Controllers;
use App\Models\Libreria;
use App\Models\Libro;
use Illuminate\Http\Request;
class LibroController extends Controller
{
// el catálogo es público, todo lo demás pide iniciar sesión
public function __construct()
{
$this->middleware('auth')->except('catalogo');
}
// GET /catalogo: página pública
public function catalogo()
{
$libros = Libro::with('libreria')->where('estado', true)->orderBy('titulo')->get();
return view('catalogo', compact('libros'));
}
// GET /libros: tabla del sistema, con filtros opcionales
public function index(Request $request)
{
$consulta = Libro::with('libreria')->where('estado', true);
if ($request->filled('titulo')) {
$consulta->where('titulo', 'like', '%' . $request->titulo . '%');
}
if ($request->filled('libreria')) {
$consulta->where('id_libreria', $request->libreria);
}
if ($request->filled('desde')) {
$consulta->whereDate('created_at', '>=', $request->desde);
}
if ($request->filled('hasta')) {
$consulta->whereDate('created_at', '<=', $request->hasta);
}
$libros = $consulta->orderBy('titulo')->get();
$librerias = Libreria::orderBy('nombre')->get();
return view('libros', compact('libros', 'librerias'));
}
// POST /libros/add_libro: guarda uno nuevo
public function addLibro(Request $request)
{
$this->validarLibro($request);
$libro = new Libro;
$libro->titulo = $request->titulo;
$libro->autor = $request->autor;
$libro->precio = $request->precio;
$libro->id_libreria = $request->libreria;
$libro->save();
return response()->json(['libro' => $libro]);
}
// GET /libros/editar_libro/{idLibro}: datos para rellenar el modal
public function editarLibro($idLibro)
{
$libro = Libro::findOrFail($idLibro);
return response()->json(['libro' => $libro]);
}
// POST /libros/guardar_edit_libro: guarda los cambios
public function guardarEdicionLibro(Request $request)
{
$this->validarLibro($request);
$libro = Libro::findOrFail($request->id);
$libro->titulo = $request->titulo;
$libro->autor = $request->autor;
$libro->precio = $request->precio;
$libro->id_libreria = $request->libreria;
$libro->save();
return response()->json(['libro' => $libro]);
}
// DELETE /libros/eliminar/{idLibro}: no borra la fila, solo la desactiva
public function eliminarLibro($idLibro)
{
$libro = Libro::findOrFail($idLibro);
$libro->estado = false;
$libro->save();
return response()->json(['mensaje' => 'Libro eliminado.']);
}
// reglas que comparten agregar y editar
private function validarLibro(Request $request)
{
$request->validate([
'titulo' => ['required', 'string', 'max:255'],
'autor' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.,\'\-]+$/u'],
'precio' => ['required', 'integer', 'min:0', 'max:9999999'],
'libreria' => ['required', 'exists:librerias,id'],
]);
}
}
