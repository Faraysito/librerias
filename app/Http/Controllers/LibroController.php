<?php

namespace App\Http\Controllers;

use App\Models\Libreria;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except('catalogo');
    }

    public function catalogo()
    {
        $libros = Libro::with('libreria')->where('estado', true)->orderBy('titulo')->get();

        return view('catalogo', compact('libros'));
    }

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

    public function editarLibro($idLibro)
    {
        $libro = Libro::findOrFail($idLibro);

        return response()->json(['libro' => $libro]);
    }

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

    public function eliminarLibro($idLibro)
    {
        $libro = Libro::findOrFail($idLibro);
        $libro->estado = false;
        $libro->save();

        return response()->json(['mensaje' => 'Libro eliminado.']);
    }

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
