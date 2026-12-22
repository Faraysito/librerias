<?php
namespace App\Http\Controllers;
use App\Models\Libreria;
class LibreriaController extends Controller
{
// GET /nosotros: página pública con la lista de librerías
public function index()
{
$librerias = Libreria::all();
return view('nosotros', compact('librerias'));
}
}
